# User Roles in the System

This document defines the user roles used in the application and their permissions.

## Role Hierarchy

1. **Super Admin** - Highest level of access
2. **Admin (1-5)** - Administrative access with different levels
3. **Moderator (1-5)** - Moderation access with different levels
4. **Workshop Participant** - Users who have participated in workshops
5. **Regular Student** - Regular members of the organization
6. **Applicant** - Users who have applied but not yet approved

## Role Descriptions

### Super Admin
- Full access to all system features
- Can manage all other user roles
- Can configure system settings

### Admin (Levels 1-5)
- Level 1: Basic administrative access
- Level 2: Extended administrative access
- Level 3: Advanced administrative access
- Level 4: Senior administrative access
- Level 5: Full administrative access (except super admin features)

### Moderator (Levels 1-5)
- Level 1: Basic moderation access
- Level 2: Extended moderation access
- Level 3: Advanced moderation access
- Level 4: Senior moderation access
- Level 5: Full moderation access

### Workshop Participant
- Users who have completed workshop programs
- Can access workshop-related content
- Can apply for regular student status

### Regular Student
- Full members of the organization
- Access to all student features
- Can participate in events and programs

### Applicant
- Users who have submitted applications
- Limited access until approved
- Cannot log in to the system until role is upgraded

## Role Permissions

| Role | Can Login | Can Access Admin | Can Manage Users | Can Manage Content |
|------|-----------|------------------|------------------|-------------------|
| Super Admin | Yes | Yes (Full) | Yes (Full) | Yes (Full) |
| Admin (1-5) | Yes | Yes (Level-based) | Yes (Level-based) | Yes (Level-based) |
| Moderator (1-5) | Yes | Limited | Limited | Limited |
| Workshop Participant | Yes | No | No | No |
| Regular Student | Yes | No | No | No |
| Applicant | No | No | No | No |

## Role Transition Rules

1. **Applicant** → **Workshop Participant**: After completing a workshop program
2. **Workshop Participant** → **Regular Student**: After approval by admin
3. **Regular Student** → **Moderator (1-5)**: By admin promotion
4. **Moderator (1-5)** → **Admin (1-5)**: By super admin promotion
5. **Admin (1-5)** → **Super Admin**: By super admin promotion

## Implementation Notes

- The `user_role` field in the `users` table stores the role as a string
- Role levels are stored as "role (level)" format (e.g., "admin (3)", "moderator (2)")
- The User model provides helper methods to check roles:
  - `isAdmin()` - Checks for admin or super admin
  - `isModerator()` - Checks for moderator roles
  - `isRegularStudent()` - Checks for regular student role
  - `isWorkshopParticipant()` - Checks for workshop participant role
  - `isAdminLevel($level)` - Checks for specific admin level
  - `isModeratorLevel($level)` - Checks for specific moderator level
  - `canLogin()` - Checks if user can log in (not applicant)
