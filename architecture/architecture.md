Swiggy Food Delivery Application – AWS Architecture

Project Architecture

Users access the application through the custom domain.

1. Amazon Route 53 – Manages domain DNS.
2. AWS Certificate Manager – Provides SSL/TLS certificate.
3. Application Load Balancer – Receives HTTPS traffic and distributes requests.
4. EC2 Auto Scaling Group – Maintains application server instances.
5. Amazon EC2 – Hosts the PHP food delivery application.
6. Amazon RDS MySQL – Stores customer, restaurant, menu and order data.

Network Architecture

- Custom VPC: 10.0.0.0/16
- Two Availability Zones.
- Two public subnets.
- Two private application subnets.
- Two private database subnets.
- Internet Gateway.
- Two NAT Gateways.

 Security

- Application servers run in private subnets.
- Database runs in private subnets.
- Security groups control communication between tiers.
- Database credentials are stored in AWS Systems Manager Parameter Store.
- EC2 instances use an IAM role.

 Monitoring

- Amazon CloudWatch Logs.
- EC2 CPU utilization alarm.
- RDS CPU utilization alarm.

 Database Configuration

Amazon RDS MySQL – Single-AZ deployment.

 Application Features

- User registration and login.
- Restaurant listing.
- Food menu.
- Shopping cart.
- Order placement.
- Order history.