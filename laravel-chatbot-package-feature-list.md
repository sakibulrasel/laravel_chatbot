# Laravel Chatbot Package — Feature List & Better Approach

## 1. Package Goal

This Laravel package will allow any Laravel project owner to install a chatbot system into their application.

After installation, the package will:

- Create required database tables
- Register chatbot routes automatically
- Provide an admin/questionnaire management panel
- Let the installer create a protected admin username and password
- Allow the admin to add questions, answers, keywords, and chatbot behavior
- Provide a frontend chatbot widget/API that responds based on configured questionnaire data

---

## 2. Main Features

### 2.1 Package Installation

The package should be installable using Composer:

```bash
composer require your-vendor/laravel-chatbot
```

After installing, the user should run:

```bash
php artisan chatbot:install
```

The install command should:

- Publish package config file
- Publish migration files
- Run migrations
- Ask for chatbot admin username
- Ask for chatbot admin password
- Save admin credentials securely
- Generate default settings
- Optionally seed demo questionnaire data

Example install prompt:

```text
Enter chatbot admin username:
Enter chatbot admin password:
Confirm password:
Do you want to install demo questions? yes/no
```

---

## 3. Database Features

### 3.1 Chatbot Admin Table

Used to store package admin login credentials.

Recommended table: `chatbot_admins`

Fields:

```text
id
username
password
name
email nullable
status
last_login_at nullable
created_at
updated_at
```

Important:

- Password must be hashed using Laravel `Hash::make()`
- Never store plain password in `.env` or config file

---

### 3.2 Questionnaire Table

Used to store chatbot question-answer data.

Recommended table: `chatbot_questionnaires`

Fields:

```text
id
question
answer
keywords nullable
category_id nullable
status
sort_order
created_at
updated_at
```

Example:

```text
Question: What are your working hours?
Answer: We are open from 9 AM to 6 PM.
Keywords: working hours, open time, close time, office time
```

---

### 3.3 Categories Table

Used to organize questions.

Recommended table: `chatbot_categories`

Fields:

```text
id
name
slug
status
created_at
updated_at
```

Example categories:

- General
- Pricing
- Support
- Delivery
- Account
- Technical

---

### 3.4 Conversations Table

Used to track chatbot conversations.

Recommended table: `chatbot_conversations`

Fields:

```text
id
session_id
user_id nullable
ip_address nullable
user_agent nullable
started_at
ended_at nullable
created_at
updated_at
```

---

### 3.5 Messages Table

Used to store user messages and bot replies.

Recommended table: `chatbot_messages`

Fields:

```text
id
conversation_id
sender_type
message
matched_questionnaire_id nullable
confidence_score nullable
created_at
updated_at
```

`sender_type` examples:

```text
user
bot
admin
```

---

### 3.6 Settings Table

Used to manage chatbot behavior.

Recommended table: `chatbot_settings`

Fields:

```text
id
key
value
created_at
updated_at
```

Example settings:

```text
chatbot_name = Support Bot
fallback_message = Sorry, I could not understand your question.
welcome_message = Hello! How can I help you today?
widget_position = bottom-right
primary_color = #2563eb
collect_user_email = false
```

---

## 4. Route Features

The package should automatically register routes using the package service provider.

### 4.1 Admin Routes

Admin route prefix example:

```text
/chatbot-admin
```

Routes:

```text
GET  /chatbot-admin/login
POST /chatbot-admin/login
POST /chatbot-admin/logout
GET  /chatbot-admin/dashboard
GET  /chatbot-admin/questionnaires
POST /chatbot-admin/questionnaires
GET  /chatbot-admin/questionnaires/{id}/edit
PUT  /chatbot-admin/questionnaires/{id}
DELETE /chatbot-admin/questionnaires/{id}
GET  /chatbot-admin/settings
POST /chatbot-admin/settings
```

Admin routes should be protected by custom middleware:

```text
chatbot.admin.auth
```

---

### 4.2 Public Chatbot Routes

Routes:

```text
GET  /chatbot/widget
POST /chatbot/message
GET  /chatbot/config
```

These routes can be used by the frontend widget.

---

## 5. Authentication Features

### 5.1 Custom Chatbot Admin Login

The package should not depend on the main Laravel app's user table.

Better approach:

- Create separate `chatbot_admins` table
- Create custom login controller
- Create custom middleware
- Use Laravel session guard or simple session-based custom auth

This keeps the package independent and reusable.

---

### 5.2 Middleware Protection

Middleware should check if chatbot admin is logged in.

Example logic:

```text
If session has chatbot_admin_id:
    allow access
Else:
    redirect to /chatbot-admin/login
```

---

## 6. Admin Panel Features

### 6.1 Dashboard

Dashboard should show:

- Total questions
- Active questions
- Total conversations
- Unanswered questions
- Recent messages
- Most asked questions

---

### 6.2 Questionnaire Management

Admin can:

- Add question and answer
- Add keywords
- Select category
- Enable/disable question
- Edit question
- Delete question
- Search questions
- Import/export questions

---

### 6.3 Unanswered Questions

Better feature:

When chatbot cannot find a good answer, save the user question into an unanswered questions table or mark it in messages.

Admin can later review and convert unanswered questions into questionnaire entries.

This is very useful for improving chatbot quality over time.

---

### 6.4 Chatbot Settings

Admin can configure:

- Chatbot name
- Welcome message
- Fallback message
- Theme color
- Widget position
- Enable/disable chatbot
- Show/hide branding
- Store conversation history
- Collect name/email before chat

---

## 7. Chatbot Response Logic

### 7.1 Basic Matching

First version can use simple matching:

- Exact question match
- Keyword match
- Similar text match
- Category-based match

Example:

```text
User asks: What time do you open?
System checks:
- question column
- keywords column
- similar text score
```

---

### 7.2 Better Approach: Hybrid Matching

Recommended response logic:

1. Normalize user message
2. Check exact match
3. Check keyword match
4. Check similarity score
5. Return best answer if score is high enough
6. Otherwise return fallback message
7. Save unanswered question for admin review

---

### 7.3 Future AI-Based Matching

Later, you can add AI integration:

- OpenAI
- Gemini
- Claude
- Ollama/local model
- Vector embeddings
- RAG-based answer generation

Better architecture:

Start with rule-based matching first, then add AI as optional driver.

Do not make AI required in the first version because many users may not want API cost.

---

## 8. Frontend Widget Features

The package can provide a ready-to-use chatbot widget.

Widget features:

- Floating chat button
- Chat popup window
- Welcome message
- Send message input
- Bot response display
- Typing indicator
- Mobile responsive design
- Configurable color
- Configurable position

Example embed:

```blade
<x-chatbot-widget />
```

Or JavaScript embed:

```html
<script src="/chatbot/widget.js"></script>
```

---

## 9. Configuration File

Publish config file:

```bash
php artisan vendor:publish --tag=chatbot-config
```

Example config file:

```php
return [
    'route_prefix' => 'chatbot-admin',
    'public_route_prefix' => 'chatbot',
    'middleware' => ['web'],
    'admin_middleware' => ['web', 'chatbot.admin.auth'],
    'store_conversations' => true,
    'enable_widget' => true,
    'fallback_message' => 'Sorry, I could not understand your question.',
];
```

---

## 10. Artisan Commands

Recommended commands:

```bash
php artisan chatbot:install
php artisan chatbot:create-admin
php artisan chatbot:reset-password
php artisan chatbot:publish-assets
php artisan chatbot:seed-demo
php artisan chatbot:clear-history
```

---

## 11. Security Features

Important security requirements:

- Hash admin passwords
- Use CSRF protection for admin forms
- Use middleware for protected routes
- Validate all form requests
- Sanitize chatbot messages
- Rate-limit public chatbot message endpoint
- Do not expose admin routes publicly without authentication
- Avoid storing sensitive user chat data unless needed
- Add config option to disable conversation logging

Recommended route protection:

```php
Route::middleware(['web', 'throttle:60,1'])->group(function () {
    Route::post('/chatbot/message', ...);
});
```

---

## 12. Better Ideas & Improvements

### 12.1 Multi-Project / Multi-Tenant Support

If your package may be used in SaaS applications, support multi-tenancy.

Add fields like:

```text
tenant_id nullable
website_id nullable
```

This allows different websites or clients to use different chatbot data.

---

### 12.2 Import / Export Questions

Allow admin to import questions from CSV or Excel.

Example CSV:

```text
question,answer,keywords,category,status
What are your hours?,We are open 9 AM to 6 PM.,hours time open,General,active
```

Export is also useful for backup.

---

### 12.3 Conversation Analytics

Add analytics page:

- Most asked questions
- Most failed questions
- Daily conversation count
- Popular categories
- Conversion rate

---

### 12.4 Human Handoff

Add option for chatbot to show contact form or WhatsApp link when it cannot answer.

Example:

```text
I could not find the answer. Do you want to contact support?
```

---

### 12.5 API-First Design

Build the chatbot backend as API-first.

This allows use from:

- Laravel Blade
- Vue
- React
- Flutter
- Mobile apps
- External websites

---

### 12.6 Optional AI Driver System

Use a driver-based design:

```text
rule_based
openai
gemini
ollama
custom
```

Config example:

```php
'engine' => 'rule_based',
```

This keeps the package flexible.

---

### 12.7 Versioned Questionnaire

Allow admins to keep history of answers.

Useful fields:

```text
version
created_by
updated_by
published_at
```

---

## 13. Recommended First Version Scope

For version 1, keep it simple and stable.

### Version 1 Features

- Install command
- Migration publishing
- Admin username/password setup
- Admin login/logout
- Questionnaire CRUD
- Category CRUD
- Public chatbot endpoint
- Basic keyword matching
- Fallback message
- Conversation logging
- Unanswered question tracking
- Basic widget
- Settings page

Avoid adding AI in version 1 unless the basic package is stable.

---

## 14. Suggested Package Structure

```text
laravel-chatbot/
├── composer.json
├── config/
│   └── chatbot.php
├── database/
│   └── migrations/
├── resources/
│   ├── views/
│   │   ├── admin/
│   │   └── widget/
│   └── assets/
├── routes/
│   └── web.php
├── src/
│   ├── ChatbotServiceProvider.php
│   ├── Console/
│   │   ├── InstallChatbot.php
│   │   ├── CreateAdmin.php
│   │   └── ResetPassword.php
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Services/
│   │   ├── ChatbotService.php
│   │   ├── MatchingService.php
│   │   └── ConversationService.php
│   └── Support/
└── README.md
```

---

## 15. Best Development Approach

Recommended development order:

1. Create package skeleton
2. Create service provider
3. Create config file
4. Create migrations
5. Create models
6. Create install command
7. Create admin login
8. Create questionnaire CRUD
9. Create chatbot message API
10. Create matching service
11. Create widget UI
12. Add settings page
13. Add unanswered question tracking
14. Add tests
15. Prepare README documentation

---

## 16. Final Recommendation

Yes, this package is fully possible.

The best approach is:

- Use an install command instead of automatic migration during Composer install
- Store admin credentials in database, not config
- Keep package independent from the host app user table
- Start with rule-based questionnaire matching
- Add AI integration later as an optional driver
- Track unanswered questions so chatbot quality improves over time
- Build the public chatbot as API-first so it can work with web and mobile apps
