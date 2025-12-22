# Screenshots & UI Guide

## Page-by-Page Overview

### 1. Landing Page (index.php)
**Description**: Automatically redirects to login page
- Clean redirect to authentication

### 2. Login Page (public/login.php)
**Features**:
- Email and password fields
- Modern gradient background
- "Register here" link for new users
- Remembers user type after login
- Flash messages for feedback

**Design Elements**:
- Centered card layout
- Plane icon header
- Purple gradient background
- Blue primary buttons
- Form validation

### 3. Registration Page (public/register.php)
**Features**:
- Full name, email, password fields
- Password confirmation
- Phone number
- User type selection (Company/Passenger)
- Client-side validation

**Flow**:
- Step 1: Basic registration
- Step 2: Profile completion (redirects automatically)

### 4. Complete Profile Page (public/complete_profile.php)
**For Companies**:
- Bio text area
- Address field
- Location field (optional)
- Logo upload

**For Passengers**:
- Profile photo upload (optional)
- Passport image upload (required)

### 5. Company Dashboard (public/company/dashboard.php)
**Statistics Cards**:
- Total Flights
- Completed Flights
- Pending Flights
- Total Revenue
- Total Passengers
- Account Balance

**Features**:
- Flight list table with status badges
- Clickable rows to view details
- "Add New Flight" button
- Navigation menu
- Company logo in header

**Color Scheme**:
- Blue for active/pending
- Green for completed
- Orange for warnings
- Red for cancelled

### 6. Add Flight Page (public/company/add_flight.php)
**Form Fields**:
- Flight name
- Auto-generated Flight ID
- Itinerary builder (add multiple cities)
- Total passenger capacity
- Ticket price
- Departure date/time picker
- Arrival date/time picker
- Description (optional)
- Layovers checkbox

**Interactive Features**:
- Dynamic city addition/removal
- City name autocomplete
- Date validation
- Real-time form validation

### 7. Flight Details Page (public/company/flight_details.php)
**Information Displayed**:
- Flight ID and name
- Status badge
- Complete itinerary
- Departure and arrival times
- Price and passenger count
- Layover indication

**Passenger Lists**:
- **Registered Passengers Table**:
  - Name, email, phone
  - Number of seats
  - Total paid
  - Booking date
  - Message button
  
- **Pending Passengers Table**:
  - Shows pending payment bookings
  - Status badges

**Actions**:
- Cancel flight (only if not started/completed)
- Automatic refund modal confirmation

### 8. Company Profile (public/company/profile.php)
**Profile Header**:
- Large logo display
- Company name
- Account type badge
- Contact information
- Account balance
- Edit profile button

**Information Sections**:
- Company bio
- Address and location
- Flight statistics
- Grid of all flights with status

### 9. Passenger Dashboard (public/passenger/dashboard.php)
**Statistics Cards**:
- Current flights count
- Completed flights count
- Account balance

**Action Buttons**:
- Add Money (dummy button with modal)
- Search Flights

**Current Flights Section**:
- Card layout for each booking
- Flight details
- Company information
- Departure time
- Number of seats
- Status badges

**Completed Flights Table**:
- Historical booking data
- Company names
- Routes
- Dates

### 10. Search Flights Page (public/passenger/search_flights.php)
**Search Panel**:
- From city (with autocomplete)
- To city (with autocomplete)
- Date picker
- Layovers checkbox
- Search and Clear buttons

**Results Display**:
- Grid layout of flight cards
- Each card shows:
  - Flight ID
  - Available seats badge
  - Flight name
  - Company name with icon
  - Route with arrow
  - Via cities (if applicable)
  - Departure and arrival times
  - Price
  - "View & Book" button

**Features**:
- Real-time seat availability
- Sold out indication
- Company logos displayed

### 11. Flight Info Page (public/passenger/flight_info.php)
**Left Section - Flight Details**:
- Flight name and ID
- Company information with logo
- Complete route
- Layover warning
- Departure/arrival dates
- Available seats counter
- Price display
- Description
- "Message Company" button

**Right Section - Booking Form**:
- Seat selection (1 to max available)
- Real-time total calculation
- Current balance display
- Payment method dropdown:
  - From Account Balance
  - Cash
- Balance validation
- "Book Now" button

**Modals**:
- Message company modal

### 12. My Bookings Page (public/passenger/my_bookings.php)
**Bookings Table**:
- Flight ID
- Flight name
- Route
- Company
- Departure date
- Number of seats
- Total paid
- Payment method badge
- Status badge (Confirmed/Pending/Cancelled)
- Cancel button (for eligible bookings)

**Features**:
- Color-coded status
- Cancellation with confirmation modal
- Automatic refund information

### 13. Passenger Profile (public/passenger/profile.php)
**Profile Header**:
- Profile photo
- Full name
- Passenger badge
- Email and phone
- Account balance
- Edit button

**Information Cards**:
- Personal information
- Passport document link
- Travel statistics
- Booking count

### 14. Messages Page (public/company/messages.php & public/passenger/messages.php)
**Layout**:
- Two-column design
- Left: Conversations list
- Right: Active chat

**Conversations List**:
- User avatars
- Names with badges (Company/Passenger)
- Last message preview
- Active conversation highlight

**Chat Area**:
- Message history
- Sent/received message bubbles
- Timestamps
- Message input at bottom
- Send button

**Features**:
- Conversation grouping
- Scroll to bottom on load
- Simple message board (not real-time)

### 15. Edit Profile Pages (public/company/edit_profile.php & public/passenger/edit_profile.php)
**Form Fields**:
- Name
- Phone
- Company specific: Bio, Address, Location, Logo upload
- Passenger specific: Photo upload

**Features**:
- Pre-filled with current data
- File upload for images
- Save/Cancel buttons

## Design System

### Color Palette
- **Primary Blue**: #2563eb (buttons, links)
- **Secondary Green**: #10b981 (success, money)
- **Warning Orange**: #f59e0b (pending, warnings)
- **Danger Red**: #ef4444 (cancel, errors)
- **Dark Gray**: #1f2937 (text, headers)
- **Light Gray**: #f9fafb (backgrounds)

### Typography
- **Font Family**: Segoe UI, Tahoma, Geneva, Verdana
- **Headings**: Bold, larger sizes
- **Body**: Regular weight, 16px base

### Components
- **Cards**: White background, rounded corners, shadow
- **Buttons**: Rounded, hover effects, icon support
- **Badges**: Rounded pills, color-coded
- **Tables**: Striped rows, hover effects
- **Forms**: Clean inputs, validation states
- **Modals**: Overlay, centered, animated

### Responsive Design
- Mobile-friendly navigation
- Stacked layouts on small screens
- Touch-friendly buttons
- Readable font sizes

## User Flow Diagrams

### Company Flow
1. Register → Complete Profile → Dashboard
2. Dashboard → Add Flight → View Flight Details
3. Flight Details → View Passengers → Message Passenger
4. Can cancel flights (with refunds)

### Passenger Flow
1. Register → Complete Profile → Dashboard
2. Dashboard → Add Money → Search Flights
3. Search → Flight Info → Book → My Bookings
4. Can cancel bookings (with refunds)
5. Can message companies

## Status Indicators

### Flight Status
- 🔵 **Pending**: Future flight (blue badge)
- 🟠 **In Progress**: Currently flying (orange badge)
- 🟢 **Completed**: Finished (green badge)
- 🔴 **Cancelled**: Cancelled by company (red badge)

### Booking Status
- 🟢 **Confirmed**: Paid and confirmed (green badge)
- 🟠 **Pending**: Awaiting cash payment (orange badge)
- 🔴 **Cancelled**: Cancelled by passenger (red badge)

### Payment Method
- 🟢 **Account**: Paid from balance (green badge)
- 🟠 **Cash**: Pay at office (orange badge)

## Interactive Elements

### Hover Effects
- Cards lift on hover
- Buttons darken on hover
- Table rows highlight
- Links underline

### Click Actions
- Cards are clickable (full area)
- Buttons have pressed state
- Forms validate on submit
- Modals close on background click

### Animations
- Modal slide-in
- Fade transitions
- Smooth scrolling
- Loading spinners (where applicable)

## Accessibility Features
- Clear labels for inputs
- High contrast text
- Keyboard navigation support
- Error messages
- Success feedback
- Loading states

This comprehensive UI provides an excellent user experience with modern design patterns and intuitive navigation!
