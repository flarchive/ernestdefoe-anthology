<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Builder;

// Newest first, keyset-paged on (created_at, discussion_id), the table's key: without this every page is a full scan and a sort.
return [
    'up' => function (Builder $schema) {
        $schema->table('anthology_chapters', function (Blueprint $table) {
            $table->index(['created_at', 'discussion_id']);
        });
    },
    'down' => function (Builder $schema) {
        $schema->table('anthology_chapters', function (Blueprint $table) {
            $table->dropIndex(['created_at', 'discussion_id']);
        });
    },
];
