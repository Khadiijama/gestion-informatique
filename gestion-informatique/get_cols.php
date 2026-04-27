<?php
$tables = ['equipment', 'utilisateurs', 'affectations'];
foreach($tables as $table) {
    if(Schema::hasTable($table)) {
        echo "TABLE: $table\n";
        print_r(Schema::getColumnListing($table));
    }
}
