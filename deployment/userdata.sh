#!/bin/bash
set -e

dnf update -y
dnf install -y httpd php php-mysqlnd php-fpm git awscli-2

systemctl enable httpd
systemctl enable php-fpm

cd /opt
git clone --depth 1 https://github.com/Manisathvika/swiggy-food-delivery-aws.git

cp -a /opt/swiggy-food-delivery-aws/application/. /var/www/html/

DB_PASSWORD=$(aws ssm get-parameter \
    --name "/swiggy/db/password" \
    --with-decryption \
    --query "Parameter.Value" \
    --output text \
    --region ap-southeast-1)

cat >> /etc/php-fpm.d/www.conf <<'EOF'

; Swiggy database configuration
env[DB_HOST] = swiggy-db.criucs8uy0qz.ap-southeast-1.rds.amazonaws.com
env[DB_NAME] = swiggy
env[DB_USER] = admin
EOF

printf 'env[DB_PASS] = %s\n' "$DB_PASSWORD" >> /etc/php-fpm.d/www.conf

unset DB_PASSWORD

chown -R apache:apache /var/www/html

systemctl start php-fpm
systemctl restart httpd

echo "Swiggy deployment completed"