<?php

namespace ErnestDefoe\Anthology\Tests\integration\api;

use ErnestDefoe\Anthology\Tests\integration\AnthologyTestCase;
use PHPUnit\Framework\Attributes\Test;

/**
 * Newest-first readers (Estuary) page series by (created_at, id) and chapters by (created_at, discussion_id);
 * the index is what keeps that from being a full scan and a sort.
 */
class CreatedAtIndexTest extends AnthologyTestCase
{
    #[Test]
    public function series_and_chapters_are_indexed_by_created_at_then_id(): void
    {
        $schema = $this->database()->getSchemaBuilder();

        // Chapters are keyed by their discussion, so that is the tie-breaker there.
        foreach (['anthology_series' => 'id', 'anthology_chapters' => 'discussion_id'] as $table => $key) {
            $columns = array_map(fn ($index) => $index['columns'], $schema->getIndexes($table));
            $this->assertContains(['created_at', $key], $columns, $table);
        }
    }
}
