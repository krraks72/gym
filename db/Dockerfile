# replace TIME_ZONE variable for your time zone region
ARG TIME_ZONE=America/Lima

ARG MARIA_DB_VERSION=11.0.2
FROM mariadb:${MARIA_DB_VERSION}

ENV TZ=${TIME_ZONE}

RUN cp /usr/share/zoneinfo/America/Lima /etc/localtime
RUN echo "${TIME_ZONE}" >  /etc/timezone

# Copy migration script
COPY import /usr/local/bin/import

# Copy database file into root directory
COPY database.sql /tmp

# Dar permisos de ejecución al script
RUN chmod +x /usr/local/bin/import
