# Deployment Guide for Food Donation Platform

This guide provides instructions for deploying the Food Donation Platform on different hosting platforms.

## 🌐 Deployment Options

### Option 1: Deploy on InfinityFree (Free Hosting)

#### Prerequisites:
- An InfinityFree account
- FTP client (like FileZilla) or InfinityFree's file manager
- Database hosting (InfinityFree provides MySQL)

#### Steps:

1. **Sign up for InfinityFree**
   - Go to https://infinityfree.net/
   - Create a free account
   - Choose a domain name for your application

2. **Prepare your files**
   - Ensure all project files are ready
   - Test the application locally before deployment

3. **Upload files**
   - Using FTP client:
     - Host: ftp.yourdomain.infinityfreeapp.com
     - Username: Your InfinityFree username
     - Password: Your InfinityFree password
     - Upload all files to the public_html directory
   - OR use InfinityFree's file manager in the control panel

4. **Set up the database**
   - Access your InfinityFree control panel
   - Go to MySQL Databases
   - Create a new database
   - Note down the database name, username, and password
   - Use the database manager to import database_schema.sql

5. **Update configuration**
   - Edit `includes/db.php` with your database credentials:
   ```php
   define('DB_HOST', 'sql.infinityfree.com');
   define('DB_USER', 'your_db_username');
   define('DB_PASS', 'your_db_password');
   define('DB_NAME', 'your_db_name');
   ```

6. **Test the application**
   - Visit your domain (e.g., yourdomain.infinityfreeapp.com)
   - Verify all functionality works properly

### Option 2: Deploy on Render (Free Tier Available)

#### Prerequisites:
- A Render account
- Git repository with your code

#### Steps:

1. **Prepare your application for Render**
   - Create a `.render-buildpacks` file or use PHP buildpack
   - Ensure your project structure is correct
   - Create a `Procfile` with: `web: vendor/bin/heroku-php-apache2 .`

2. **Create a Git repository**
   - Initialize Git in your project folder
   - Add and commit all files
   - Push to GitHub, GitLab, or Bitbucket

3. **Deploy on Render**
   - Sign in to Render (https://render.com/)
   - Click "New +" and select "Web Service"
   - Connect your Git repository
   - Select PHP build environment
   - Configure environment variables for database settings
   - Set root directory if needed

4. **Set up the database**
   - Create a PostgreSQL or MySQL database on Render
   - Update your application to use the database connection string

5. **Update configuration**
   - Use environment variables for database credentials:
   ```php
   define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
   define('DB_USER', $_ENV['DB_USER'] ?? 'root');
   define('DB_PASS', $_ENV['DB_PASS'] ?? '');
   define('DB_NAME', $_ENV['DB_NAME'] ?? 'food_donation');
   ```

## 📋 Pre-deployment Checklist

- [ ] All functionality tested locally
- [ ] Database schema imported successfully
- [ ] Default admin account created
- [ ] Error handling implemented
- [ ] Security measures in place
- [ ] All required files included
- [ ] Database connection configured
- [ ] Application loads without errors

## ⚠️ Important Notes

1. **Database Configuration**
   - Update database credentials in `includes/db.php` before deployment
   - Ensure the database user has necessary permissions

2. **File Permissions**
   - Ensure proper file permissions for web server access
   - Most files should be 644, directories 755

3. **Security Considerations**
   - Change default admin password immediately after deployment
   - Use strong passwords for database
   - Implement HTTPS if possible
   - Regularly update dependencies

4. **Performance**
   - Optimize images before deployment
   - Consider caching for better performance
   - Monitor resource usage

## 🐛 Troubleshooting

### Common Issues:

1. **Database Connection Errors**
   - Verify database credentials
   - Check if database server is accessible
   - Ensure database exists and schema is imported

2. **File Not Found Errors**
   - Verify file paths are correct
   - Check file permissions
   - Ensure all files were uploaded

3. **Session Issues**
   - Verify session directory permissions
   - Check PHP configuration for session handling

## 🔄 Maintenance

- Regularly backup your database
- Monitor application logs for errors
- Keep PHP version updated if possible
- Regular security checks

## 📞 Support

For issues with deployment:
- Check hosting provider's documentation
- Verify PHP version compatibility (requires PHP 7.0+)
- Ensure MySQL extension is enabled

---

Your Food Donation Platform is now ready for deployment! The application provides a complete solution for connecting food donors with receivers, helping reduce waste and fight hunger in communities.