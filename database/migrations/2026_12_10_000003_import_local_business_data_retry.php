<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    public function up(): void
    {
        $dumpPath = database_path('bandeng_enak.dump');
        if (! is_file($dumpPath)) {
            return;
        }

        $statements = $this->businessDataInserts(file_get_contents($dumpPath));
        $tableOrder = ['users', 'products', 'transactions', 'transaction_details', 'carts'];
        $statementCount = array_sum(array_map('count', $statements));

        if ($statementCount === 0) {
            throw new RuntimeException('Local SQL dump contains no supported business data inserts.');
        }

        DB::transaction(function () use ($statements, $tableOrder): void {
            foreach ($tableOrder as $table) {
                foreach ($statements[$table] ?? [] as $statement) {
                    DB::unprepared($statement);
                }
            }
        });

        Log::info('Imported local business data', [
            'tables' => array_keys(array_filter($statements)),
            'statements' => $statementCount,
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

            if ($quote === null) {
                if (substr($sql, $index, 2) === '/*') {
                    $commentEnd = strpos($sql, '*/', $index + 2);
                    if ($commentEnd === false) {
                        break;
                    }
                    $index = $commentEnd + 1;
                    continue;
                }

                if ($character === '#' || (substr($sql, $index, 2) === '--' && ctype_space($sql[$index + 2] ?? ''))) {
                    $lineEnd = strpos($sql, "\n", $index);
                    if ($lineEnd === false) {
                        break;
                    }
                    $index = $lineEnd;
                    continue;
                }
            }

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
