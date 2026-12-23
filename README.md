\# Swiggy-Like Food Delivery Application on AWS



\## Project Overview

A three-tier food delivery web application deployed on AWS, demonstrating cloud infrastructure, application deployment, scalability, networking, security, and monitoring.



\## Architecture

\- Amazon Route 53 for DNS.

\- AWS Certificate Manager for HTTPS.

\- Application Load Balancer for traffic distribution.

\- EC2 Auto Scaling Group across two Availability Zones.

\- Private application subnets.

\- Amazon RDS MySQL in private database subnets.



\## AWS Services

\- Amazon VPC

\- Public and private subnets

\- Internet Gateway

\- NAT Gateways

\- Application Load Balancer

\- Amazon EC2

\- EC2 Auto Scaling

\- Amazon RDS MySQL

\- AWS Systems Manager Parameter Store

\- AWS IAM

\- Amazon CloudWatch

\- Amazon Route 53

\- AWS Certificate Manager



\## Application Features

\- User registration and login

\- Restaurant listing

\- Food menu browsing

\- Shopping cart

\- Order placement

\- Order history



\## Security

\- Application servers deployed in private subnets.

\- Database deployed in private subnets.

\- Security groups restrict communication between tiers.

\- Database credentials stored in Systems Manager Parameter Store as SecureString.

\- EC2 instances use an IAM role.



\## Monitoring

\- CloudWatch collection of Apache access and error logs.

\- EC2 CPU utilization alarm.

\- RDS CPU utilization alarm.



\## Deployment

Application deployment is automated using an EC2 Launch Template User Data script.



\## Repository Structure

\- `application/` - PHP application

\- `database/` - Database schema and sample data

\- `deployment/` - EC2 deployment script

\- `architecture/` - Architecture documentation

\- `screenshots/` - Project evidence



\## Availability Note

The application tier runs across two Availability Zones using an Application Load Balancer and Auto Scaling. The RDS database currently uses Single-AZ deployment.



\## Author

Cloud Engineering Project

