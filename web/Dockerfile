FROM php:8.2-apache

# Apache: run .phtml as PHP too. The upload blocklist blocks .php but forgets
# .phtml, so this is what makes the upload -> RCE step land.
RUN a2enmod rewrite headers \
 && printf '%s\n' \
      '<FilesMatch "\.(phtml|php)$">' \
      '  SetHandler application/x-httpd-php' \
      '</FilesMatch>' \
      > /etc/apache2/conf-available/phtml.conf \
 && a2enconf phtml

# Lab PHP settings: show errors (friendly for beginners) and let JS read the
# session cookie (so stored XSS can steal it).
RUN { \
      echo 'display_errors=On'; \
      echo 'allow_url_fopen=On'; \
      echo 'session.cookie_httponly=0'; \
    } > /usr/local/etc/php/conf.d/lab.ini

# App code + the file the RCE reads.
COPY src/ /var/www/html/
COPY message.txt /flag.txt
RUN chmod 644 /flag.txt \
 && mkdir -p /data /var/www/html/uploads \
 && chown -R www-data:www-data /data /var/www/html/uploads \
 && chmod 775 /var/www/html/uploads

EXPOSE 80
