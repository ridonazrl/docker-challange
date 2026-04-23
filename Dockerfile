# Base image Debian 12 (Bookworm)
FROM debian:12

# NonInteraksi
ENV DEBIAN_FRONTEND=noninteractive

# Install package
RUN apt-get update && apt-get install -y \
	apache2 \
	mariadb-server \
	php \
	libapache2-mod-php \
	php-mysql \
	php-curl \
	php-gd \
	php-mbstring \
	php-xml \
	php-zip \
	vsftpd \
	openssh-server \
	wget
	&& rm -rf /var/lib/apt/lists/*
	
# Mariadb
RUN service mariadb start && \
	mariadb -e "CREATE USER 'rido'@'localhost' IDENTIFIED BY '123';" && \
	mariadb -e "CREATE DATABASE IF NOT EXISTS wordpress;" && \
	mariadb -e "GRANT ALL PRIVILEGES ON wordpress.* TO 'rido'@'localhost';" && \
	mariadb -e "FLUSH PRIVILEGES;"

# Wordpress
WORKDIR /var/www/html
RUN wget https://wordpress.org/lates.tar.gz && \
	tar xfz latest.tar.gz --strip-component=1 && \
	rm -f latest.tar.gz && \
	chown -R www-data:www-data /var/www/html && \ 
	chmod -R 755 /var/www/html
