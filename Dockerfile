FROM wordpress:cli AS wpcli

FROM wordpress:php8.3-apache
COPY --from=wpcli /usr/local/bin/wp /usr/local/bin/wp
COPY wp-content/ /usr/src/wordpress/wp-content/
COPY docker/wp-init.sh /usr/local/bin/wp-init
COPY docker/morrow-seed.php /usr/local/share/morrow-seed.php
RUN chmod +x /usr/local/bin/wp-init
ENTRYPOINT ["wp-init"]
CMD ["apache2-foreground"]
