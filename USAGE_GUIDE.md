# 📖 Usage Guide

## Getting Started

After setting up the application (see QUICKSTART.md), you'll have access to different features based on your role.

## User Roles

### Regular User
- Access to public pages
- Can send and receive messages
- Can view their own profile

### Admin User  
- All regular user features
- Access to admin dashboard
- User management capabilities
- System statistics

## Features Walkthrough

### 1. Navigation

**Side Navigation** (visible on all pages):
- Home
- About
- Contact
- Services
- Messages
- Admin Dashboard (admin only)
- User Management (admin only)

**User Menu** (top right):
- Shows your name and role
- Click to see dropdown
- Logout option

### 2. Public Pages

#### Home Page (`/`)
- Hero section with app description
- 6 feature cards showing capabilities
- User count footer (live count)
- Call-to-action buttons

#### About Page (`/about`)
- Mission and Vision cards
- Timeline showing project milestones
- Team section (placeholder)

#### Contact Page (`/contact`)
- Contact form (visual only)
- Office location information
- Email and phone details
- Social media links

#### Services Page (`/services`)
- 6 service offerings:
  - Custom Development
  - Security Audits
  - Performance Optimization
  - Cloud Deployment
  - Technical Consulting
  - Ongoing Support
- Detailed descriptions with checklists
- Call-to-action at bottom

### 3. Messaging System (`/messages`)

#### For All Users:

**Conversation List** (left sidebar):
- Shows all your conversations
- Click any conversation to view
- Unread indicators (blue dot)
- Last message preview
- Timestamp (e.g., "2 hours ago")
- Auto-refreshes every 5 seconds

**Message Thread** (main area):
- Your messages: Blue bubbles (right side)
- Their messages: Gray bubbles (left side)
- Timestamps below each message
- Read receipts (checkmark for read messages)
- Auto-scrolls to latest message

**Send Message** (bottom):
1. Select recipient from dropdown
2. Type your message
3. Character counter (max 5,000)
4. Click "Send Message"
5. Success notification appears

**Tips:**
- Messages update in real-time (5-second polling)
- Click a conversation to mark as read
- Send messages to any user in the system

### 4. Admin Dashboard (`/admin/dashboard`)

**Statistics Cards:**
- Total Users
- New Users This Month
- Admin Users
- Regular Users
- Unread Messages
- Total Messages

**Quick Actions:**
- Manage Users → Go to user management
- View Messages → Go to messages
- Go to Home → Return to homepage

### 5. User Management (`/admin/users`)

**Features:**

**Search:**
- Type in search bar to filter by name or email
- Updates in real-time

**Sort:**
- Click column headers to sort
- ID, Name, Email, Created At
- Toggle ascending/descending

**Inline Edit:**
1. Click "Edit" on any user
2. Input fields appear
3. Modify name and/or email
4. Click checkmark to save
5. Click X to cancel

**Role Toggle:**
- Click the role badge to switch between Admin/Regular
- Cannot change your own role
- Color-coded: Purple (Admin), Green (Regular)

**Delete User:**
- Click "Delete" button
- Confirmation dialog appears
- Cannot delete yourself
- Deleted users and their messages are removed

**Pagination:**
- 10 users per page
- Navigation at bottom of table

## Common Workflows

### As a Regular User

**Sending a Message:**
1. Navigate to Messages
2. Scroll to "Send New Message" section
3. Select recipient from dropdown
4. Type your message
5. Click "Send Message"
6. Your message appears in the thread

**Reading Messages:**
1. Navigate to Messages
2. See your conversations in the list
3. Unread conversations have a blue dot
4. Click any conversation to view
5. Messages are automatically marked as read

### As an Admin

**Managing Users:**
1. Navigate to Admin Dashboard
2. Click "Manage Users" or go to User Management
3. Use search to find specific users
4. Click "Edit" to modify user details
5. Toggle roles with the role badge
6. Delete users if needed

**Monitoring System:**
1. Navigate to Admin Dashboard
2. Review statistics cards
3. Check new user registrations
4. Monitor message activity
5. Use quick actions for common tasks

**Checking User Activity:**
1. Go to User Management
2. Sort by "Created At" to see newest users
3. Check user count on dashboard
4. Review message statistics

## Tips & Tricks

### Navigation
- Use the side nav to quickly switch between pages
- On mobile, tap hamburger menu for navigation
- Breadcrumbs show your current location

### Livewire Updates
- Most components update automatically
- No page refresh needed
- Watch for loading indicators

### Keyboard Shortcuts
- Tab: Navigate between form fields
- Enter: Submit forms (where applicable)
- Escape: Close modals/dropdowns

### Mobile Usage
- Fully responsive on all devices
- Touch-friendly interfaces
- Optimized for small screens
- Mobile menu for navigation

## Customization

### Changing User Information
**Regular Users:**
- Currently managed by admin only
- Will add profile page in future updates

**Admins:**
- Can edit any user's information
- Can change user roles
- Can delete users

### Theme Colors
Colors are defined in `tailwind.config.js`:
- Primary: Indigo shades
- Secondary: Purple shades
- Accent: Pink shades

To customize, edit the color values in the config file.

## Troubleshooting

### Messages Not Updating
- Check if you're on the Messages page
- Auto-refresh is every 5 seconds
- Manually refresh the page if needed

### Cannot Access Admin Features
- Make sure you're logged in as admin
- Check your role: admin@example.com
- Regular users cannot access admin routes

### Forms Not Submitting
- Check for validation errors (shown in red)
- Ensure all required fields are filled
- Check browser console for errors

### Page Not Loading
- Clear browser cache
- Check if server is running
- Verify database connection

## API Endpoints

### Health Check
```
GET /health
```
Returns:
```json
{
  "status": "ok",
  "database": "laravel_starter",
  "timestamp": "2024-10-19 12:00:00"
}
```

### Routes List
To see all available routes:
```bash
php artisan route:list
```

## Security Best Practices

### As a User
- Keep your password secure
- Log out when finished
- Don't share your credentials

### As an Admin
- Regularly review user list
- Monitor for suspicious activity
- Keep admin credentials secure
- Only grant admin access to trusted users

## Need Help?

1. Check this guide first
2. Read the README.md for setup issues
3. Check Laravel documentation
4. Check Livewire documentation
5. Review the code comments

## Reporting Issues

If you find a bug:
1. Note the steps to reproduce
2. Check browser console for errors
3. Check Laravel logs in `storage/logs/`
4. Include error messages in your report

---

Happy coding! 🚀

