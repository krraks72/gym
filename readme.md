## GYM Project (Version 1.0.0)
The main branch is the 'develop' branch that includes the updates where it was made: the 'dockerization' of the project, fixes for development on `cpanel` and `xampp` platforms.
<br>
When the necessary tests have been carried out, the `merge` corresponding to the `main` branch will be carried out.

Credenciales de super administrador
👤 Usuario: admin@gym.org
🔒 Contraseña: 123456

## Installation

* [Docker installation](#Docker-installation)
* [Cpanel installation](#Cpanel-installation)
* [Xampp installation](#Xampp-installation)

## Docker installation

### Requirements

Your system needs the following programs:
* Docker
* Docker Compose
* Make

### Steps

Clone the project from the repository url.
```shell
git clone <repository url>
```

Enter the directory.
```shell
cd <directory name>
```

Before running the make commands, you need create a new docker network using the name "cake5_gym".
<br>
If you need change de network name, then you need modify the network in docker compose file.
```shell
docker network create cake5_gym
```

Clone `.env.example` to `.env` file.
```shell
cp .env.example .env
```

Default ports for app and forward DB are 80 and 3306 respectively,If you need change the application ports then uncomment the following environment variables and define new values.<br>
Example:
```dotenv
export APP_PORT=8875
export FORWARD_DB_PORT=33075
```

Run `make build` command to build the images for app and db containers.
```shell
make build
```

Run `make up` command to up the containers if the containers are not active.
```shell
make up
```

Run `make db.migrate container=<db_container_name>` command to migrate database information.
<br>
If you need change container name, then you need modify the name in docker compose file.
```shell
make db.migrate container=cake5_gym_db
```

### Makefile
If you need more information about `make` commands for this project, then you need review the Makefile file in this repository.

### Observations
If you are using a 'Windows' operating system, please note that sometimes there may be an issue with networks. Therefore, before creating a new network, you will need to run the following command.
```shell
docker network --prune
```
The above command delete all networks.

## Cpanel installation

The compressed file does not need any modification, it includes an .htaccess file for the correct functioning of the routes without needing to alter the structure of the original project.
[gym.zip](docs/gym.zip)

* Download `gym.zip` file from `docs` directory and uncompressed al content in your `public_html` directory.
* Create a new database `gym`.
* From `db` directory import database.sql in your cpanel database.
* In your cpanel set the php version to 8.2 using CloudLinux Manager.
* Edit .env file, replace data for your database credentials:
* For production mode set `APP_DEBUG` in `false`.

```dotenv

export APP_NAME="pcajkuwd_gym"
export DEBUG="false"
export APP_ENCODING="UTF-8"
export APP_DEFAULT_LOCALE="en_US"
export APP_DEFAULT_TIMEZONE="UTC"
export SECURITY_SALT="443f17f835d748f0a6bc48dc04d1dbbf094511a4bc0899f2e3b88e0a18f8931b"

export DB_HOST="localhost"
export DB_USER="pcajkuwd_root"
export DB_PASS="Xl34c574B"
export DB_PORT="3306"
export DB_NAME="pcajkuwd_gym"
```

## Xampp installation

This project only works with version 8.2 of XAMPP. It is recommended to download XAMPP with PHP version 8.2.
<br>
The project configuration only allows installation in the htdocs folder and not in child folders.

* Download `gym.zip` file from `docs` directory and uncompressed al content in your `htdocs` directory.
* Create a new database `gym` in your phpmyadmin.
* From `db` directory import database.sql in your phpmyadmin.
* Edit .env file, replace data for your database credentials:
* For production mode set `APP_DEBUG` in `false`.

```dotenv
export APP_NAME="gym"
export DEBUG="false"
export APP_ENCODING="UTF-8"
export APP_DEFAULT_LOCALE="en_US"
export APP_DEFAULT_TIMEZONE="UTC"
export SECURITY_SALT="__SALT__"

export DB_HOST="localhost"
export DB_USER="root"
export DB_PASS=""
export DB_PORT="3306"
export DB_NAME="gym"
```

* The result of your project structure is like:
  <br> ![](docs/structure.png)
* Run Xampp server and put URL in your web browser `http://localhost`.
* If you have an error like this.
  <br> ![](docs/intl_error.png)
* First of all stop the xampp and then kindly remove the starting semicolon ( ; ) from your xampp/php/php.ini the following code.
  * `;extension=intl`
* And then restart your xampp server.

### Enjoy it!
