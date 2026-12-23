#!/bin/bash

# Update system packages
dnf update -y

# Install Apache, PHP and required extensions
dnf install -y httpd php php-mysqlnd php-mbstring php-json php-cli

# Start Apache
systemctl enable httpd
systemctl start httpd

# Create application directory
mkdir -p /var/www/html

# Set permissions
chown -R apache:apache /var/www/html

# Restart Apache
systemctl restart httpd

echo "Swiggy application server setup completed"