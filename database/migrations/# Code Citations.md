# Code Citations

## License: unknown
https://github.com/dmwema/maajabu-back/tree/d00d9aa445133035f6bb6af74f993e6d029aea1e/database/migrations/2022_02_02_163754_create_paiements_table.php

```
up()
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table-
```

