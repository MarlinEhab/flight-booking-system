<?php

/**
 * MongoDB Query Conversion Examples
 * Use these patterns to convert remaining PHP files from MySQL to MongoDB
 */

// ==========================================
// EXAMPLE 1: Find One User
// ==========================================

// MySQL (OLD)
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// MongoDB (NEW)
$user = $usersCollection->findOne(['_id' => toObjectId($user_id)]);
$user = mongoDocToArray($user);

// ==========================================
// EXAMPLE 2: Find Multiple Flights
// ==========================================

// MySQL (OLD)
$stmt = $pdo->prepare("SELECT * FROM flights WHERE company_id = ? ORDER BY start_time DESC");
$stmt->execute([$company_id]);
$flights = $stmt->fetchAll(PDO::FETCH_ASSOC);

// MongoDB (NEW)
$flightsCursor = $flightsCollection->find(
    ['company_id' => $company_id],
    ['sort' => ['start_time' => -1]]
);
$flights = mongoDocsToArray(iterator_to_array($flightsCursor));

// ==========================================
// EXAMPLE 3: Insert New Flight
// ==========================================

// MySQL (OLD)
$stmt = $pdo->prepare("
    INSERT INTO flights (company_id, name, itinerary, fees, passenger_limit, start_time, end_time, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->execute([$company_id, $name, $itinerary, $fees, $limit, $start, $end, 'pending']);

// MongoDB (NEW)
$result = $flightsCollection->insertOne([
    'company_id' => $company_id,
    'name' => $name,
    'itinerary' => $itinerary,
    'fees' => (float) $fees,
    'passenger_limit' => (int) $limit,
    'start_time' => new MongoDB\BSON\UTCDateTime(strtotime($start) * 1000),
    'end_time' => new MongoDB\BSON\UTCDateTime(strtotime($end) * 1000),
    'status' => 'pending',
    'created_at' => mongoNow()
]);
$flight_id = (string) $result->getInsertedId();

// ==========================================
// EXAMPLE 4: Update User Profile
// ==========================================

// MySQL (OLD)
$stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, tel = ? WHERE id = ?");
$stmt->execute([$name, $email, $tel, $user_id]);

// MongoDB (NEW)
$usersCollection->updateOne(
    ['_id' => toObjectId($user_id)],
    ['$set' => [
        'name' => $name,
        'email' => $email,
        'tel' => $tel
    ]]
);

// ==========================================
// EXAMPLE 5: Update Balance (Increment)
// ==========================================

// MySQL (OLD)
$stmt = $pdo->prepare("UPDATE users SET account_balance = account_balance + ? WHERE id = ?");
$stmt->execute([$amount, $user_id]);

// MongoDB (NEW)
$usersCollection->updateOne(
    ['_id' => toObjectId($user_id)],
    ['$inc' => ['account_balance' => (float) $amount]]
);

// ==========================================
// EXAMPLE 6: Update Balance (Decrement)
// ==========================================

// MySQL (OLD)
$stmt = $pdo->prepare("UPDATE users SET account_balance = account_balance - ? WHERE id = ?");
$stmt->execute([$amount, $user_id]);

// MongoDB (NEW)
$usersCollection->updateOne(
    ['_id' => toObjectId($user_id)],
    ['$inc' => ['account_balance' => -(float) $amount]]
);

// ==========================================
// EXAMPLE 7: Delete/Cancel Flight
// ==========================================

// MySQL (OLD)
$stmt = $pdo->prepare("UPDATE flights SET status = 'cancelled' WHERE id = ?");
$stmt->execute([$flight_id]);

// MongoDB (NEW)
$flightsCollection->updateOne(
    ['_id' => toObjectId($flight_id)],
    ['$set' => ['status' => 'cancelled']]
);

// ==========================================
// EXAMPLE 8: Count Documents
// ==========================================

// MySQL (OLD)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM passenger_flights WHERE flight_id = ? AND status = 'registered'");
$stmt->execute([$flight_id]);
$count = $stmt->fetchColumn();

// MongoDB (NEW)
$count = $passengerFlightsCollection->countDocuments([
    'flight_id' => $flight_id,
    'status' => 'registered'
]);

// ==========================================
// EXAMPLE 9: Search with LIKE
// ==========================================

// MySQL (OLD)
$stmt = $pdo->prepare("SELECT * FROM flights WHERE itinerary LIKE ? AND itinerary LIKE ?");
$stmt->execute(["%$from%", "%$to%"]);
$flights = $stmt->fetchAll(PDO::FETCH_ASSOC);

// MongoDB (NEW)
$flightsCursor = $flightsCollection->find([
    'itinerary' => [
        '$regex' => $from,
        '$options' => 'i'  // case insensitive
    ],
    '$and' => [[
        'itinerary' => [
            '$regex' => $to,
            '$options' => 'i'
        ]
    ]]
]);
$flights = mongoDocsToArray(iterator_to_array($flightsCursor));

// Or simpler version if both must match:
$flightsCursor = $flightsCollection->find([
    '$and' => [
        ['itinerary' => ['$regex' => $from, '$options' => 'i']],
        ['itinerary' => ['$regex' => $to, '$options' => 'i']]
    ]
]);

// ==========================================
// EXAMPLE 10: JOIN-like Query (Messages with User Info)
// ==========================================

// MySQL (OLD)
$stmt = $pdo->prepare("
    SELECT m.*, s.name AS sender_name, r.name AS receiver_name
    FROM messages m
    JOIN users s ON m.sender_id = s.id
    JOIN users r ON m.receiver_id = r.id
    WHERE m.sender_id = ? OR m.receiver_id = ?
    ORDER BY m.timestamp DESC
");
$stmt->execute([$user_id, $user_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// MongoDB (NEW) - Using aggregation pipeline
$messagesCursor = $messagesCollection->aggregate([
    [
        '$match' => [
            '$or' => [
                ['sender_id' => $user_id],
                ['receiver_id' => $user_id]
            ]
        ]
    ],
    [
        '$sort' => ['timestamp' => -1]
    ]
]);
$messages = [];
foreach ($messagesCursor as $msg) {
    $msgArray = mongoDocToArray($msg);

    // Manually fetch user details
    $sender = $usersCollection->findOne(['_id' => toObjectId($msg['sender_id'])]);
    $receiver = $usersCollection->findOne(['_id' => toObjectId($msg['receiver_id'])]);

    $msgArray['sender_name'] = $sender ? $sender['name'] : 'Unknown';
    $msgArray['receiver_name'] = $receiver ? $receiver['name'] : 'Unknown';

    $messages[] = $msgArray;
}

// ==========================================
// EXAMPLE 11: Transaction (Multiple Operations)
// ==========================================

// MySQL (OLD)
$pdo->beginTransaction();
try {
    $stmt1 = $pdo->prepare("UPDATE users SET account_balance = account_balance - ? WHERE id = ?");
    $stmt1->execute([$amount, $passenger_id]);

    $stmt2 = $pdo->prepare("INSERT INTO passenger_flights (passenger_id, flight_id, status) VALUES (?, ?, 'registered')");
    $stmt2->execute([$passenger_id, $flight_id]);

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    throw $e;
}

// MongoDB (NEW) - Sessions for transactions
$session = $mongoClient->startSession();
$session->startTransaction();
try {
    $usersCollection->updateOne(
        ['_id' => toObjectId($passenger_id)],
        ['$inc' => ['account_balance' => -(float) $amount]],
        ['session' => $session]
    );

    $passengerFlightsCollection->insertOne([
        'passenger_id' => $passenger_id,
        'flight_id' => $flight_id,
        'status' => 'registered',
        'created_at' => mongoNow()
    ], ['session' => $session]);

    $session->commitTransaction();
} catch (Exception $e) {
    $session->abortTransaction();
    throw $e;
}

// ==========================================
// EXAMPLE 12: IN Query
// ==========================================

// MySQL (OLD)
$stmt = $pdo->prepare("SELECT * FROM users WHERE id IN (?, ?, ?)");
$stmt->execute([$id1, $id2, $id3]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// MongoDB (NEW)
$usersCursor = $usersCollection->find([
    '_id' => [
        '$in' => [
            toObjectId($id1),
            toObjectId($id2),
            toObjectId($id3)
        ]
    ]
]);
$users = mongoDocsToArray(iterator_to_array($usersCursor));

// ==========================================
// QUICK REFERENCE
// ==========================================

/*
MySQL Operator    |  MongoDB Operator
------------------|-------------------
=                 |  (implicit equality)
>                 |  $gt
>=                |  $gte
<                 |  $lt
<=                |  $lte
!=                |  $ne
IN                |  $in
NOT IN            |  $nin
LIKE '%text%'     |  $regex
AND               |  $and (or implicit)
OR                |  $or
*/
