
variable "aws_region" {
  description = "AWS region for ShopSphere infrastructure"
  type        = string
  default     = "ap-south-1"
}

variable "instance_type" {
  description = "EC2 instance type"
  type        = string
  default     = "t3.micro"
}

variable "ssh_allowed_cidr" {
  description = "Your public IP allowed to SSH into EC2"
  type        = string
  default     = "59.103.181.155/32"
}

variable "public_key_path" {
  description = "Path to the SSH public key"
  type        = string
  default     = "~/.ssh/shopsphere-terraform.pub"
}

variable "project_name" {
  description = "Project name for AWS resources"
  type        = string
  default     = "ShopSphere"
}
