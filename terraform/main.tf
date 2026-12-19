
# Get latest Ubuntu 24.04 LTS AMI
data "aws_ami" "ubuntu" {
  most_recent = true
  owners      = ["099720109477"]

  filter {
    name   = "name"
    values = ["ubuntu/images/hvm-ssd-gp3/ubuntu-noble-24.04-amd64-server-*"]
  }

  filter {
    name   = "architecture"
    values = ["x86_64"]
  }

  filter {
    name   = "virtualization-type"
    values = ["hvm"]
  }
}

# Create VPC
resource "aws_vpc" "shopsphere_vpc" {
  cidr_block           = "10.0.0.0/16"
  enable_dns_support   = true
  enable_dns_hostnames = true

  tags = {
    Name    = "shopsphere-vpc"
    Project = var.project_name
  }
}

# Create Public Subnet
resource "aws_subnet" "shopsphere_public_subnet" {
  vpc_id                  = aws_vpc.shopsphere_vpc.id
  cidr_block              = "10.0.1.0/24"
  availability_zone       = "${var.aws_region}a"
  map_public_ip_on_launch = true

  tags = {
    Name    = "shopsphere-public-subnet"
    Project = var.project_name
  }
}

# Internet Gateway
resource "aws_internet_gateway" "shopsphere_igw" {
  vpc_id = aws_vpc.shopsphere_vpc.id

  tags = {
    Name = "shopsphere-igw"
  }
}

# Route Table
resource "aws_route_table" "shopsphere_route_table" {
  vpc_id = aws_vpc.shopsphere_vpc.id

  route {
    cidr_block = "0.0.0.0/0"
    gateway_id = aws_internet_gateway.shopsphere_igw.id
  }

  tags = {
    Name = "shopsphere-public-route-table"
  }
}

# Associate Route Table with Subnet
resource "aws_route_table_association" "shopsphere_route_association" {
  subnet_id      = aws_subnet.shopsphere_public_subnet.id
  route_table_id = aws_route_table.shopsphere_route_table.id
}

# Security Group
resource "aws_security_group" "shopsphere_sg" {
  name        = "shopsphere-security-group"
  description = "Security group for ShopSphere EC2"
  vpc_id      = aws_vpc.shopsphere_vpc.id

  # SSH access from your IP only
  ingress {
    description = "SSH access"
    from_port   = 22
    to_port     = 22
    protocol    = "tcp"
    cidr_blocks = [var.ssh_allowed_cidr]
  }

  # ShopSphere web application
  ingress {
    description = "ShopSphere web access"
    from_port   = 8081
    to_port     = 8081
    protocol    = "tcp"
    cidr_blocks = ["0.0.0.0/0"]
  }

  # Outbound access
  egress {
    from_port   = 0
    to_port     = 0
    protocol    = "-1"
    cidr_blocks = ["0.0.0.0/0"]
  }

  tags = {
    Name = "shopsphere-security-group"
  }
}

# Create AWS Key Pair
resource "aws_key_pair" "shopsphere_key" {
  key_name   = "shopsphere-terraform-key"
  public_key = file(pathexpand(var.public_key_path))

  tags = {
    Name = "shopsphere-key"
  }
}

# Create Ubuntu EC2 Instance
resource "aws_instance" "shopsphere_server" {
  ami                         = data.aws_ami.ubuntu.id
  instance_type               = var.instance_type
  subnet_id                   = aws_subnet.shopsphere_public_subnet.id
  vpc_security_group_ids      = [aws_security_group.shopsphere_sg.id]
  key_name                    = aws_key_pair.shopsphere_key.key_name
  # No auto-assigned public IP: the server is reached through the Elastic IP
  # below, which is explicit, stable across stop/start, and easy to audit.
  associate_public_ip_address = false

  root_block_device {
    volume_size           = 20
    volume_type           = "gp3"
    encrypted             = true
    delete_on_termination = true
  }

  tags = {
    Name    = "ShopSphere-Ubuntu-Server"
    Project = var.project_name
    OS      = "Ubuntu 24.04 LTS"
  }
}

# Elastic IP: the one deliberate public entry point (web on 8081, SSH from the
# allowed CIDR only; both are controlled by the security group above).
resource "aws_eip" "shopsphere_eip" {
  domain   = "vpc"
  instance = aws_instance.shopsphere_server.id

  tags = {
    Name    = "shopsphere-eip"
    Project = var.project_name
  }

  depends_on = [aws_internet_gateway.shopsphere_igw]
}
