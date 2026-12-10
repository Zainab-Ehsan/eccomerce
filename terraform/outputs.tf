
output "ec2_instance_id" {
  description = "ShopSphere EC2 instance ID"
  value       = aws_instance.shopsphere_server.id
}

output "ec2_public_ip" {
  description = "Public IP of ShopSphere EC2"
  value       = aws_instance.shopsphere_server.public_ip
}

output "ec2_public_dns" {
  description = "Public DNS of ShopSphere EC2"
  value       = aws_instance.shopsphere_server.public_dns
}

output "ssh_command" {
  description = "SSH command to connect to EC2"
  value       = "ssh -i ~/.ssh/shopsphere-terraform ubuntu@${aws_instance.shopsphere_server.public_ip}"
}
