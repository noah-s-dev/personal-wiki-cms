# Personal Wiki CMS

A simple, elegant Personal Wiki Content Management System built with PHP and MySQL. This system allows users to create, edit, and organize personal notes or knowledge entries in a structured format with a focus on usability, simplicity, and a distraction-free writing environment.

## 🚀 Project Overview

Personal Wiki CMS is a lightweight, self-hosted content management system designed for individuals who want to create and maintain their personal knowledge base. It provides a clean, distraction-free interface for writing, organizing, and linking related content in a wiki-style format.

The system is perfect for:
- Personal note-taking and knowledge management
- Learning and research documentation
- Project planning and documentation
- Personal wiki creation
- Content organization and linking

## 🛠️ Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+ / MariaDB 10.2+
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Web Server**: Apache, Nginx, or PHP built-in server
- **Security**: PHP password_hash(), CSRF protection, SQL injection prevention
- **Database Access**: PDO with prepared statements

## ✨ Key Features

### Core Functionality
- **User Authentication**: Secure registration and login system with password hashing
- **Page Management**: Create, edit, and delete wiki-style pages with rich content
- **Internal Linking**: Connect pages using simple `[[Page Title]]` syntax
- **Search Functionality**: Find pages by title or content keywords with highlighting
- **Responsive Design**: Clean, mobile-friendly interface optimized for reading and writing

### Security Features
- Password hashing using PHP's `password_hash()` function
- CSRF token protection on all forms
- Input sanitization and validation
- SQL injection prevention using prepared statements
- Session management with timeout protection

### User Experience
- Distraction-free writing environment
- Real-time character counting
- Auto-resizing text areas
- Markdown-style formatting support
- Intuitive navigation and search
- Mobile-responsive design

## 👥 User Roles

### Regular User
- Create and edit personal wiki pages
- Use internal linking between pages
- Search through their content
- Manage their own pages (create, edit, delete)

### Administrator (Default)
- All regular user capabilities
- Access to system-wide settings
- User management capabilities
- System maintenance functions

## 📁 Project Structure

```
personal-wiki-cms/
├── assets/
│   └── css/
│       └── style.css          # Main stylesheet
├── config/
│   ├── config.php             # Main configuration
│   └── database.php           # Database configuration
├── includes/
│   ├── auth.php               # Authentication functions
│   └── pages.php              # Page management functions
├── sql/
│   └── setup.sql              # Database schema
├── delete.php                  # Page deletion handler
├── edit.php                    # Page editor
├── index.php                   # Main dashboard
├── login.php                   # Login page
├── logout.php                  # Logout handler
├── pages.php                   # Page listing
├── register.php                # User registration
├── search.php                  # Advanced search
├── view.php                    # Page viewer
└── README.md                   # This file
```

## ⚙️ Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB 10.2+)
- Web server (Apache, Nginx, or built-in PHP server for development)
- PDO MySQL extension enabled

### 1. Download and Setup
Clone or download the project files to your web server directory:
```bash
git clone https://github.com/noah-s-dev/personal-wiki-cms.git
cd personal-wiki-cms
```

### 2. Database Setup
1. Create a MySQL database for the application:
```sql
CREATE DATABASE personal_wiki_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Import the database schema:
```bash
mysql -u your_username -p personal_wiki_cms < sql/setup.sql
```

### 3. Configuration
Edit the database configuration in `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'personal_wiki_cms');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### 4. Web Server Configuration

#### Apache
Ensure your Apache server has mod_rewrite enabled and allows .htaccess files.

#### Nginx
Add this location block to your Nginx configuration:
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
```

#### Development Server
For development, use PHP's built-in server:
```bash
cd personal-wiki-cms
php -S localhost:80
```

**Note**: If you're using a different project folder name, update the `BASE_URL` in `config/config.php` to match your project path (e.g., `http://localhost/your-project-name`).

### 5. Initial Access
Visit your application in a web browser at:
- **URL**: `http://localhost/personal-wiki-cms`

You can log in with the default admin account:
- **Username**: admin
- **Password**: admin123

**Important**: Change this password immediately after your first login by creating a new account and deleting the default admin account.

**Note**: If your project is in a different folder, access it at `http://localhost/your-project-folder-name`.

## 📖 Usage

### Getting Started
1. **Login**: Use the default admin credentials or register a new account
2. **Create Your First Page**: Click "New Page" to start writing
3. **Add Content**: Use the markdown-style editor to format your content
4. **Link Pages**: Connect related pages using `[[Page Title]]` syntax
5. **Search**: Use the search box to find pages by title or content

### Writing and Formatting
The editor supports markdown-style formatting:

#### Headers
```
# Main Header
## Sub Header  
### Small Header
```

#### Text Formatting
```
**bold text** for bold
*italic text* for italic
```

#### Internal Links
```
[[Page Title]] - Links to another page
[[New Page]] - Creates a link to create a new page if it doesn't exist
```

### Page Management
- **Creating Pages**: Click "New Page" and enter title and content
- **Editing Pages**: Navigate to any page and click "Edit Page"
- **Deleting Pages**: Go to the page and click "Delete Page" (cannot be undone)

### Search and Navigation
- **Basic Search**: Use the search box in the navigation bar
- **Advanced Search**: Visit the dedicated search page for more options
- **Internal Navigation**: Use the dashboard and follow internal links between pages

## 🎯 Intended Use

Personal Wiki CMS is designed for:

### Personal Use
- Individual knowledge management
- Personal note-taking and organization
- Learning and research documentation
- Personal project planning

### Educational Use
- Student note-taking systems
- Research documentation
- Learning resource organization
- Academic project management

### Small Team Use
- Shared knowledge bases
- Team documentation
- Project collaboration
- Internal knowledge sharing

### Development and Testing
- Learning PHP and MySQL development
- Understanding CMS architecture
- Testing web application concepts
- Prototyping ideas

## 📄 License

**License for RiverTheme**
RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**
The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---

**© 2025 RiverTheme. All rights reserved.**