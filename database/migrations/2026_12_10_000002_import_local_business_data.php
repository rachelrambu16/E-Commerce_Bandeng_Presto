<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    public function up(): void
    {
        $dumpPath = database_path('bandeng_enak.dump');

        // The dump is added only for the one-time Railway import. A normal
        // install without the optional file should continue with migrations.
        if (! is_file($dumpPath)) {
            return;
        }

        $statements = $this->businessDataInserts(file_get_contents($dumpPath));
        $tableOrder = ['users', 'products', 'transactions', 'transaction_details', 'carts'];

        DB::transaction(function () use ($statements, $tableOrder): void {
            foreach ($tableOrder as $table) {
                foreach ($statements[$table] ?? [] as $statement) {
                    DB::unprepared($statement);
                }
            }
        });

        Log::info('Imported local business data', [
            'tables' => array_keys(array_filter($statements)),
            'statements' => array_sum(array_map('count', $statements)),
        ]);
    }

    public function down(): void
    {
        // Imported user and transaction records are retained on rollback.
    }

    /** @return array<string, list<string>> */
    private function businessDataInserts(string $sql): array
    {
        $allowedTables = ['users', 'products', 'transactions', 'transaction_details', 'carts'];
        $statements = [];
        $statement = '';
        $quote = null;
        $length = strlen($sql);

        for ($index = 0; $index < $length; $index++) {
            $character = $sql[$index];
            $statement .= $character;

            if ($quote !== null) {
                if ($character === '\\' && $index + 1 < $length) {
                    $statement .= $sql[++$index];
                    continue;
                }

                if ($character === $quote) {
                    if ($index + 1 < $length && $sql[$index + 1] === $quote) {
                        $statement .= $sql[++$index];
                    } else {
                        $quote = null;
                    }
                }

                continue;
            }

            if (in_array($character, ["'", '"', '`'], true)) {
                $quote = $character;
                continue;
            }

            if ($character !== ';') {
                continue;
            }

            if (preg_match('/^\s*INSERT\s+INTO\s+`?([a-zA-Z0-9_]+)`?/i', $statement, $matches)) {
                $table = strtolower($matches[1]);
                if (in_array($table, $allowedTables, true)) {
                    $statements[$table][] = trim($statement);
                }
            }

            $statement = '';
        }

        return $statements;
    }
};
