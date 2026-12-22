<?php

return [

    // Máximo de URLs por arquivo. O Sitemap Protocol permite até 50.000;
    // valores maiores são reduzidos a esse limite. Acima dele, /sitemap.xml
    // passa a ser um sitemap index apontando para /sitemaps/{n}.xml.
    'max_urls_per_file' => 50000,

];
