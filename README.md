# Tech News Management System

A web-based news management application built using **CodeIgniter 4**, PHP, and MySQL. It allows users to read news articles and provides role-based functionality for authors, editors, and administrators to manage news content.

## Features

### Authentication and User Management
- User registration and login.
- Role-based access control.
- Reader, Author, Editor, and Admin roles.
- Account activation and deactivation.

### News Management
- Create, edit, view, and delete news articles.
- Upload article images.
- Manage article categories.
- Search articles by title.
- Filter articles by category.
- Pagination for news listings.
- Draft, Pending, and Published article statuses.

### Author Features
- Author profiles.
- View author information.
- Manage personal articles.
- Restrict authors to managing their own articles.

### Editor Features
- Review pending articles.
- Publish articles.
- Return articles to draft status.

### Admin Features
- Manage registered users.
- Change user roles.
- Activate or deactivate accounts.
- Manage news categories.

### User Interface
- Responsive Bootstrap 5 design.
- News article cards.
- Shared navigation and footer.
- Role-based dashboards.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| CodeIgniter 4 | PHP framework |
| MySQL / MariaDB | Database |
| HTML5 | Page structure |
| CSS3 | Styling |
| Bootstrap 5 | Responsive UI |
| JavaScript | Frontend interactions |
| Composer | PHP dependency management |

## Project Structure

```text
ci-news/
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Database/
│   │   └── Migrations/
│   ├── Filters/
│   ├── Models/
│   └── Views/
├── public/
│   └── uploads/
│       └── news/
├── tests/
├── writable/
├── .env.example
├── composer.json
├── spark
└── README.md
```

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/Vijay12345-hue/tech-news-management-system-using-codeigniter-.git
```

### 2. Open the Project

```bash
cd tech-news-management-system-using-codeigniter-
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Configure Environment

Copy `.env.example` and rename the copied file to `.env`.

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Update the database configuration in `.env` according to your local MySQL setup.

### 5. Create the Database

Create a MySQL database named:

```sql
CREATE DATABASE ci4tutorial;
```

### 6. Run Database Migrations

```bash
php spark migrate
```

### 7. Start the Development Server

```bash
php spark serve
```

Open the application in your browser:

```text
http://localhost:8080
```

## Security Notes

- Keep your `.env` file private.
- Never commit database passwords or other credentials.
- Uploaded article images and local environment files are excluded through `.gitignore`.
- Configure a production environment before deployment.

## Author

**Vijay G N**

GitHub: [Vijay12345-hue](https://github.com/Vijay12345-hue)

## License

See the [LICENSE](LICENSE) file for details.
