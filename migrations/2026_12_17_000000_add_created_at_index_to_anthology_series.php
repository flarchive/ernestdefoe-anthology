<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Builder;

// Newest first, keyset-paged on (created_at, id): without this every page is a full scan and a sort.
return [
    'up' => function (Builder $schema) {
        $schema->table('anthology_series', function (Blueprint $table) {
            $table->index(['created_at', 'id']);
        });
    },
    'down' => function (Builder $schema) {
        $schema->table('anthology_series', function (Blueprint $table) {
            $table->dropIndex(['created_at', 'id']);
        });
    },
];
