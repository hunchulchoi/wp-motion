FROM wordpress:cli AS wpcli

FROM wordpress:php8.3-apache
COPY --from=wpcli /usr/local/bin/wp /usr/local/bin/wp
COPY wp-content/ /usr/src/wordpress/wp-content/
RUN php -r 'copy("https://downloads.wordpress.org/plugin/polylang.latest-stable.zip","/tmp/polylang.zip");' \
	&& php -r '$z=new ZipArchive;$z->open("/tmp/polylang.zip");$z->extractTo("/usr/src/wordpress/wp-content/plugins/");$z->close();' \
	&& rm /tmp/polylang.zip
COPY docker/wp-init.sh /usr/local/bin/wp-init
COPY docker/morrow-seed.php docker/morrow-languages.php /usr/local/share/
RUN chmod +x /usr/local/bin/wp-init
ENTRYPOINT ["wp-init"]
CMD ["apache2-foreground"]
