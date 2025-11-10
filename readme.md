# 🧩 Student Onboarding Plugin

A custom WordPress plugin that provides a REST API endpoint for managing student onboarding.  
It allows external applications to create and manage student records, send email notifications, and log all activities — while following WordPress coding and security standards.

---

## 🚀 Installation Instructions

1. Copy the **`student-onboarding`** folder into your WordPress `wp-content/plugins/` directory.

2. Go to your **WordPress Admin Dashboard → Plugins** and activate **Student Onboarding**.

3. Ensure **Pretty Permalinks** are enabled:
   - Go to **Settings → Permalinks**
   - Click **Save Changes**

4. Check logs under:
```

wp-content/plugins/student-onboarding/logs/plugin.log

```

---

## ⚙️ Configuration Requirements

- **WordPress Version:** 6.0 or higher  
- **PHP Version:** 7.4 or higher  
- **Required PHP Extensions:** `curl`, `json`, `mbstring`, `openssl`  
- **Docker Support:** Compatible with WordPress Docker environment  

---

## 📡 API Documentation

**Endpoint:**  
```

POST /wp-json/student-onboarding/v1/students

```

**Headers:**
```

Content-Type: application/json
Authorization: Basic <base64_encoded_credentials>

````

**Request Body Example:**
```json
{
  "student_name": "John Doe",
  "email": "john@example.com",
  "course": "Pharmaceutical Sciences"
}
````

**Successful Response:**

```json
{
  "success": true,
  "message": "Student onboarding successful.",
  "student_id": 145
}
```

**Error Response:**

```json
{
  "success": false,
  "error": "Invalid email address."
}
```

---

## 🧠 Error Handling & Logging

All plugin activities — whether successful or failed — are logged in:

```
wp-content/plugins/student-onboarding/logs/plugin.log
```

**Example Log Entries:**

```
[2025-11-10 18:22:04] INFO: Student John Doe onboarded successfully.
[2025-11-10 18:24:33] ERROR: Invalid email address.
```

---

## 🪝 Hooks & Filters

The plugin includes several custom hooks and filters for developers to extend its functionality:

| Hook Type  | Name                               | Description                                                       |
| ---------- | ---------------------------------- | ----------------------------------------------------------------- |
| **Action** | `student_onboarded_successfully`   | Fires after a student record is successfully created              |
| **Filter** | `student_onboarding_validate_data` | Allows external validation or sanitization before record creation |

**Example Usage:**

```php
add_action('student_onboarded_successfully', function ($student) {
    error_log('Student onboarded: ' . $student['email']);
});

add_filter('student_onboarding_validate_data', function ($data) {
    $data['student_name'] = strtoupper($data['student_name']);
    return $data;
});
```

---

## 🧪 Testing Instructions

To test the API using **Postman**:

1. Set request type to **POST**
2. Use URL:

   ```
   http://localhost:8000/wp-json/student-onboarding/v1/students
   ```
3. Under **Authorization**, select **Basic Auth** and enter your WordPress credentials
4. Under **Body**, choose **raw** and select **JSON**
5. Paste the sample request body and click **Send**
6. Check both the response and the plugin log file

---

## 👨‍💻 Developer Notes

* Follows [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)
* Implements structured error handling using proper HTTP response codes:

  * `200` – Success
  * `400` – Validation error
  * `500` – Internal server error
* Includes logging for all API and system-level events

---

## 📂 Repository Structure

```
student-onboarding/
├── student-onboarding.php
├── includes/
│   ├── class-student-api.php
│   ├── class-student-validator.php
│   ├── logger.php
├── logs/
│   └── plugin.log
└── README.md
```

---

## 🪙 License

**MIT License © 2025**
Developed by Lannister for the WordPress Plugin Assessment Project.

```

---

✅ **Next Step:**  
Now just go to your `student-onboarding` folder, create a new file named **`README.md`**,  
paste this text into it, save, and you’re done.  

Would you like me to now generate a short **README summary (for GitHub description)** too — like the little text that appears right under the repo name when people visit your GitHub page?
```
A custom WordPress plugin providing a REST API for student onboarding, email notifications, and activity logging, built with full hooks, filters, and error handling.