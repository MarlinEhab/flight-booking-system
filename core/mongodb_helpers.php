<?php

/**
 * MongoDB Helper Functions
 * Utility functions for MongoDB operations
 */

use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

/**
 * Convert MongoDB document to array with string _id
 */
function mongoDocToArray($doc)
{
    if (!$doc) return null;
    $arr = (array) $doc;
    if (isset($arr['_id']) && $arr['_id'] instanceof ObjectId) {
        $arr['id'] = (string) $arr['_id'];
    }
    // Convert UTCDateTime to string for display
    foreach ($arr as $key => $value) {
        if ($value instanceof UTCDateTime) {
            $arr[$key] = $value->toDateTime()->format('Y-m-d H:i:s');
        }
    }
    return $arr;
}

/**
 * Convert array of MongoDB documents to arrays
 */
function mongoDocsToArray($docs)
{
    $result = [];
    foreach ($docs as $doc) {
        $result[] = mongoDocToArray($doc);
    }
    return $result;
}

/**
 * Get current timestamp for MongoDB
 */
function mongoNow()
{
    return new UTCDateTime();
}

/**
 * Convert string ID to ObjectId
 */
function toObjectId($id)
{
    if ($id instanceof ObjectId) return $id;
    try {
        return new ObjectId($id);
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Hash password
 */
function hashPassword($password)
{
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash)
{
    return password_verify($password, $hash);
}
