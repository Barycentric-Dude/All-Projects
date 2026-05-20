# EduSphere ERP API Documentation

## Base URL

```
https://your-domain.com/api/v1
```

## Authentication

All API requests (except public endpoints) require a Bearer token:

```
Authorization: Bearer <your-api-token>
```

Obtain an API token from: Settings > API Tokens in the admin panel.

### Authentication Endpoints

#### POST /auth/login

Authenticate a user and receive a token.

**Request:**
```json
{
  "email": "admin@edusphere.local",
  "password": "yourpassword"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "token": "eyJ...",
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@edusphere.local",
      "role": "admin"
    }
  }
}
```

#### POST /auth/logout

Invalidate the current token.

**Headers:** `Authorization: Bearer <token>`

**Response:**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

## Response Format

### Success Response
```json
{
  "success": true,
  "data": { ... },
  "message": "Optional success message"
}
```

### Paginated Response
```json
{
  "success": true,
  "data": [ ... ],
  "pagination": {
    "current_page": 1,
    "per_page": 20,
    "total": 100,
    "last_page": 5,
    "from": 1,
    "to": 20
  }
}
```

### Error Response
```json
{
  "success": false,
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "Human-readable error message",
    "details": { "field": ["Validation error for this field"] }
  }
}
```

## Error Codes

| Code | HTTP Status | Description |
|------|-------------|-------------|
| `UNAUTHORIZED` | 401 | Missing or invalid token |
| `FORBIDDEN` | 403 | Insufficient permissions |
| `NOT_FOUND` | 404 | Resource not found |
| `VALIDATION_ERROR` | 422 | Request validation failed |
| `RATE_LIMITED` | 429 | Too many requests |
| `INTERNAL_ERROR` | 500 | Server error |

## Endpoints

### Students

#### GET /students

List students with optional filters.

**Query Parameters:**
- `page` (int, default: 1)
- `per_page` (int, default: 20, max: 100)
- `search` (string) - search by name, email, or roll number
- `class_id` (int) - filter by class
- `status` (string) - `active` or `inactive`

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "roll_number": "STU-2024-001",
      "first_name": "John",
      "last_name": "Doe",
      "email": "john.doe@example.com",
      "phone": "+1234567890",
      "class": { "id": 5, "name": "Grade 10-A" },
      "status": "active",
      "created_at": "2024-01-15T10:30:00Z"
    }
  ],
  "pagination": { "current_page": 1, "per_page": 20, "total": 50, "last_page": 3 }
}
```

#### GET /students/{id}

Get a single student's details.

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "roll_number": "STU-2024-001",
    "first_name": "John",
    "last_name": "Doe",
    "email": "john.doe@example.com",
    "phone": "+1234567890",
    "date_of_birth": "2008-05-12",
    "gender": "male",
    "address": "123 Main St",
    "class": { "id": 5, "name": "Grade 10-A" },
    "guardian": { "name": "Jane Doe", "phone": "+1234567891", "email": "jane@example.com" },
    "status": "active"
  }
}
```

#### POST /students

Create a new student.

**Request:**
```json
{
  "first_name": "John",
  "last_name": "Doe",
  "email": "john.doe@example.com",
  "phone": "+1234567890",
  "date_of_birth": "2008-05-12",
  "gender": "male",
  "address": "123 Main St",
  "class_id": 5,
  "guardian_name": "Jane Doe",
  "guardian_phone": "+1234567891",
  "guardian_email": "jane@example.com"
}
```

**Response:**
```json
{
  "success": true,
  "data": { "id": 2, "roll_number": "STU-2024-002", ... },
  "message": "Student created successfully"
}
```

#### PUT /students/{id}

Update a student's details. Same fields as POST. Only send fields to update.

#### DELETE /students/{id}

Delete a student.

**Response:**
```json
{
  "success": true,
  "message": "Student deleted successfully"
}
```

### Teachers

#### GET /teachers

List teachers.

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "employee_id": "TCH-2024-001",
      "first_name": "Jane",
      "last_name": "Smith",
      "email": "jane.smith@example.com",
      "phone": "+1234567890",
      "subjects": [ { "id": 3, "name": "Mathematics" } ],
      "status": "active"
    }
  ]
}
```

#### POST /teachers

Create a teacher.

**Request:**
```json
{
  "first_name": "Jane",
  "last_name": "Smith",
  "email": "jane.smith@example.com",
  "phone": "+1234567890",
  "qualification": "M.Sc. Mathematics",
  "subject_ids": [3, 5]
}
```

### Classes

#### GET /classes

List classes.

**Response:**
```json
{
  "success": true,
  "data": [
    { "id": 1, "name": "Grade 10-A", "section": "A", "academic_year": "2024-2025", "teacher_id": 2, "student_count": 35 }
  ]
}
```

#### POST /classes

Create a class.

**Request:**
```json
{
  "name": "Grade 10-B",
  "section": "B",
  "academic_year_id": 1,
  "teacher_id": 3
}
```

### Subjects

#### GET /subjects

List subjects.

#### POST /subjects

Create a subject.

**Request:**
```json
{
  "name": "Physics",
  "code": "PHY101",
  "class_id": 1,
  "teacher_id": 3
}
```

### Timetable

#### GET /timetable

Get timetable entries. Supports `class_id` and `day` filters.

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "class_id": 1,
      "subject": "Mathematics",
      "teacher": "Jane Smith",
      "day": "monday",
      "start_time": "08:00",
      "end_time": "08:45",
      "room": "101"
    }
  ]
}
```

#### POST /timetable

Add timetable entry.

**Request:**
```json
{
  "class_id": 1,
  "subject_id": 3,
  "teacher_id": 1,
  "day": "monday",
  "start_time": "08:00",
  "end_time": "08:45",
  "room": "101"
}
```

### Attendance

#### POST /attendance/mark

Mark attendance for a class.

**Request:**
```json
{
  "class_id": 1,
  "date": "2024-09-01",
  "records": [
    { "student_id": 1, "status": "present" },
    { "student_id": 2, "status": "absent" },
    { "student_id": 3, "status": "late" }
  ]
}
```

**Response:**
```json
{
  "success": true,
  "message": "Attendance marked for 30 students"
}
```

#### GET /attendance

Get attendance records. Filters: `class_id`, `student_id`, `date_from`, `date_to`, `status`.

### Fees

#### GET /fees/structure

List fee structures.

#### POST /fees/structure

Create fee structure.

**Request:**
```json
{
  "name": "Annual Tuition 2024",
  "class_id": 1,
  "amount": 25000.00,
  "due_date": "2024-06-15",
  "installments": [
    { "name": "Term 1", "amount": 10000, "due_date": "2024-06-15" },
    { "name": "Term 2", "amount": 7500, "due_date": "2024-09-15" },
    { "name": "Term 3", "amount": 7500, "due_date": "2024-12-15" }
  ]
}
```

#### POST /fees/collect

Record a fee payment.

**Request:**
```json
{
  "student_id": 1,
  "fee_structure_id": 1,
  "amount": 10000.00,
  "payment_method": "cash",
  "transaction_id": "TXN12345",
  "date": "2024-06-10"
}
```

### Exams

#### GET /exams

List exams.

#### POST /exams

Create exam.

**Request:**
```json
{
  "name": "Mid-Term Examination 2024",
  "class_id": 1,
  "exam_type": "midterm",
  "start_date": "2024-10-01",
  "end_date": "2024-10-10",
  "subjects": [
    { "subject_id": 3, "max_marks": 100, "date": "2024-10-01", "start_time": "09:00", "duration_minutes": 180 },
    { "subject_id": 5, "max_marks": 100, "date": "2024-10-03", "start_time": "09:00", "duration_minutes": 180 }
  ]
}
```

#### POST /exams/results

Submit exam results.

**Request:**
```json
{
  "exam_id": 1,
  "results": [
    { "student_id": 1, "subject_id": 3, "marks_obtained": 85 },
    { "student_id": 1, "subject_id": 5, "marks_obtained": 92 }
  ]
}
```

### Communications

#### POST /communications/send

Send a message/notification.

**Request:**
```json
{
  "type": "email",
  "recipients": ["student", "parent"],
  "subject": "Parent-Teacher Meeting",
  "message": "Dear parents, the PTM is scheduled for...",
  "class_id": 1
}
```

### CMS

#### GET /cms/pages

List CMS pages.

#### POST /cms/pages

Create a page.

**Request:**
```json
{
  "title": "About Us",
  "slug": "about-us",
  "content": "<h1>About Our School</h1>...",
  "meta_title": "About Us | School Name",
  "meta_description": "Learn about our school's history and mission.",
  "status": "published"
}
```

### Reports

#### POST /reports/generate

Generate a report.

**Request:**
```json
{
  "type": "attendance_summary",
  "filters": {
    "class_id": 1,
    "date_from": "2024-09-01",
    "date_to": "2024-09-30"
  },
  "format": "pdf"
}
```

### Settings

#### GET /settings

Get system settings.

#### PUT /settings

Update system settings.

**Request:**
```json
{
  "school_name": "EduSphere International School",
  "email": "contact@school.com",
  "phone": "+1234567890",
  "address": "123 Education Lane"
}
```

## Rate Limiting

API requests are rate-limited to 60 requests per minute per token. Exceed this limit and a `429 Too Many Requests` response is returned with a `Retry-After` header.

## Pagination

All list endpoints support pagination via `page` and `per_page` query parameters. Response includes pagination metadata.
