# Database Setup Guide for Sonier's Fitness Gym

## Files Created

All migration and model files have been created successfully:

### Migrations (app/Database/Migrations/)
1. `2026-08-17-000001_CreateAdminsTable.php`
2. `2026-08-17-000002_CreateMembershipPlansTable.php`
3. `2026-08-17-000003_CreateMembersTable.php`
4. `2026-08-17-000004_CreateMemberMembershipsTable.php`
5. `2026-08-17-000005_CreateAttendanceRecordsTable.php`
6. `2026-08-17-000006_CreateAnnouncementsTable.php`
7. `2026-08-17-000007_CreateEventsTable.php`
8. `2026-08-17-000008_CreateCommunityPostsTable.php`

### Models (app/Models/)
1. `AdminModel.php`
2. `MemberModel.php`
3. `MembershipPlanModel.php`
4. `MemberMembershipModel.php`
5. `AttendanceRecordModel.php`
6. `AnnouncementModel.php`
7. `EventModel.php`
8. `CommunityPostModel.php`

### Seeder (app/Database/Seeds/)
1. `DatabaseSeeder.php` - Contains sample data for testing

---

## Step-by-Step Setup Instructions

### Step 1: Configure Database Connection

Open your `.env` file and uncomment/update these lines:

```env
#--------------------------------------------------------------------
# DATABASE
#--------------------------------------------------------------------

database.default.hostname = localhost
database.default.database = soniers_fitness_gym
database.default.username = root
database.default.password = root
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306
```

**Important:** Create the database first in phpMyAdmin or MySQL:
```sql
CREATE DATABASE soniers_fitness_gym CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

### Step 2: Run Migrations

Using CodeIgniter's migration command:

```bash
php spark migrate
```

This will create all 8 tables in the correct order.

### Step 3: Seed the Database (Optional but Recommended)

To add sample data for testing:

```bash
php spark db:seed DatabaseSeeder
```

This will insert:
- 1 admin account (username: `admin`, password: `password`)
- 4 membership plans (Monthly, Quarterly, Annual, Walk-In)
- 2 sample members (Juan Dela Cruz, Maria Santos)
- 2 member memberships
- 1 sample attendance record

### Step 4: Verify Installation

Check that all tables were created:

```bash
php spark db:table members
php spark db:table attendance_records
```

Or view in phpMyAdmin.

---

## Database Structure

### Tables Created:
1. **admins** - Staff/administrator accounts
2. **membership_plans** - Available membership plan types
3. **members** - Member information and authentication
4. **member_memberships** - Member subscription tracking
5. **attendance_records** - Check-in and walk-in logs
6. **announcements** - Gym announcements and notices
7. **events** - Community events
8. **community_posts** - Member shoutouts (with moderation)

---

## Usage Examples

### Using Models in Controllers

```php
// Get all active members
$memberModel = new \App\Models\MemberModel();
$activeMembers = $memberModel->where('status', 'active')->findAll();

// Record attendance
$attendanceModel = new \App\Models\AttendanceRecordModel();
$attendanceModel->insert([
    'member_id' => 1,
    'check_in_date' => date('Y-m-d'),
    'check_in_time' => date('H:i'),
    'check_type' => 'member',
    'member_name' => 'Juan Dela Cruz',
    'plan_name' => 'Monthly Unlimited'
]);

// Get member with membership details
$member = $memberModel->find(1);
$membership = $member->memberMemberships()->where('status', 'active')->first();
```

---

## Important Notes

1. **No Breaking Changes:** All existing files remain untouched. Only new files were added.
2. **localStorage Compatible:** Your current frontend still works. You can gradually migrate from localStorage to database.
3. **Backward Compatible:** Views and controllers continue to work as-is until you integrate the models.

---

## Troubleshooting

### Migration Errors
If you get foreign key constraint errors:
1. Ensure migrations run in order (they are numbered sequentially)
2. Check that MySQL version supports foreign keys (InnoDB engine)
3. Verify database user has CREATE/ALTER privileges

### Model Not Found
Clear CodeIgniter cache:
```bash
php spark cache:clear
```

### Database Connection Issues
- Verify MySQL service is running in XAMPP
- Check username/password in `.env` match phpMyAdmin credentials
- Ensure database `soniers_fitness_gym` exists

---

## Next Steps

1. Update controllers to use models instead of localStorage
2. Implement authentication using `AdminModel` and `MemberModel`
3. Replace JavaScript localStorage calls with database queries
4. Add form validation and CSRF protection
5. Implement admin authentication middleware

---

## Created
2026-08-17
All files verified with no syntax errors.