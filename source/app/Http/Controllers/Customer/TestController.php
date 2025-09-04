<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Customer\CustomerController;
use Session;
use DB;
use Exception;
use Illuminate\Support\Facades\Schema;

class TestController extends CustomerController
{
    protected $platform = 'customer';

    public function testAll()
    {
        Session::put('menu', 'test');
        
        $testResults = [
            'database' => $this->testDatabaseConnection(),
            'environment' => $this->testEnvironment(),
            'tables' => $this->testTables(),
            'php_info' => $this->testPhpInfo(),
            'laravel_info' => $this->testLaravelInfo(),
            'password_hashing' => $this->testPasswordHashing(),
            'schema_issues' => $this->testSchemaIssues()
        ];

        return view("{$this->platform}.test.index", compact('testResults'));
    }

    private function testDatabaseConnection()
    {
        try {
            DB::connection()->getPdo();
            $connectionName = DB::connection()->getName();
            $databaseName = DB::connection()->getDatabaseName();
            
            return [
                'status' => 'success',
                'message' => 'Database connection successful',
                'connection' => $connectionName,
                'database' => $databaseName
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Database connection failed: ' . $e->getMessage()
            ];
        }
    }

    private function testEnvironment()
    {
        return [
            'app_name' => env('APP_NAME', 'N/A'),
            'app_env' => env('APP_ENV', 'N/A'),
            'app_debug' => env('APP_DEBUG', 'N/A'),
            'app_url' => env('APP_URL', 'N/A'),
            'db_connection' => env('DB_CONNECTION', 'N/A'),
            'db_host' => env('DB_HOST', 'N/A'),
            'db_port' => env('DB_PORT', 'N/A'),
            'db_database' => env('DB_DATABASE', 'N/A'),
        ];
    }

    private function testTables()
    {
        try {
            $tables = [];
            
            // Laravel 5.5 compatible way to get table names
            $databaseName = DB::connection()->getDatabaseName();
            $tableNames = DB::select("SELECT TABLE_NAME FROM information_schema.tables WHERE table_schema = ?", [$databaseName]);
            
            // Get the configured table prefix
            $prefix = DB::connection()->getTablePrefix();
            
            foreach ($tableNames as $table) {
                // Handle different possible property names (case sensitivity)
                $tableName = isset($table->TABLE_NAME) ? $table->TABLE_NAME : 
                           (isset($table->table_name) ? $table->table_name : 
                           (isset($table->Table_Name) ? $table->Table_Name : null));
                
                if ($tableName) {
                    try {
                        // If table name already has the prefix, remove it for Laravel's DB::table() query
                        $queryTableName = $tableName;
                        if ($prefix && strpos($tableName, $prefix) === 0) {
                            $queryTableName = substr($tableName, strlen($prefix));
                        }
                        
                        // Use raw query instead to avoid prefix issues
                        $count = DB::select("SELECT COUNT(*) as count FROM `{$tableName}`")[0]->count;
                        
                        $tables[] = [
                            'name' => $tableName,
                            'count' => $count
                        ];
                    } catch (Exception $tableException) {
                        // If we can't count records in a table, still show it but with error
                        $tables[] = [
                            'name' => $tableName,
                            'count' => 'Error: ' . $tableException->getMessage()
                        ];
                    }
                }
            }
            
            return [
                'status' => 'success',
                'tables' => $tables,
                'total_tables' => count($tables)
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Could not retrieve table information: ' . $e->getMessage()
            ];
        }
    }

    private function testPhpInfo()
    {
        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A',
            'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'N/A',
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size')
        ];
    }

    private function testLaravelInfo()
    {
        return [
            'timezone' => config('app.timezone'),
            'locale' => config('app.locale'),
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
            'queue_driver' => config('queue.default'),
            'mail_driver' => config('mail.driver')
        ];
    }

    private function testPasswordHashing()
    {
        try {
            // Test sample password hashing
            $testPassword = 'test123';
            $hashedPassword = bcrypt($testPassword);
            
            // Get hashing info
            $hashInfo = password_get_info($hashedPassword);
            
            // Check if Laravel Hash facade works
            $laravelHashCheck = \Hash::check($testPassword, $hashedPassword);
            
            // Get PHP password hashing constants
            $availableAlgos = [];
            if (defined('PASSWORD_DEFAULT')) $availableAlgos[] = 'PASSWORD_DEFAULT';
            if (defined('PASSWORD_BCRYPT')) $availableAlgos[] = 'PASSWORD_BCRYPT';
            if (defined('PASSWORD_ARGON2I')) $availableAlgos[] = 'PASSWORD_ARGON2I';
            if (defined('PASSWORD_ARGON2ID')) $availableAlgos[] = 'PASSWORD_ARGON2ID';
            
            return [
                'status' => 'success',
                'hash_algorithm' => $hashInfo['algoName'] ?? 'Unknown',
                'hash_options' => $hashInfo['options'] ?? [],
                'test_hash_sample' => substr($hashedPassword, 0, 20) . '...',
                'laravel_hash_check' => $laravelHashCheck ? 'Working' : 'Failed',
                'php_default_algo' => password_get_info(password_hash('test', PASSWORD_DEFAULT))['algoName'] ?? 'Unknown',
                'available_algorithms' => $availableAlgos,
                'bcrypt_cost' => $this->getBcryptCost(),
                'hash_driver' => 'Laravel Default (Bcrypt)'
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Password hashing test failed: ' . $e->getMessage()
            ];
        }
    }
    
    private function getBcryptCost()
    {
        // Laravel 5.5 default bcrypt cost
        try {
            $testHash = bcrypt('test');
            $info = password_get_info($testHash);
            return isset($info['options']['cost']) ? $info['options']['cost'] : 10;
        } catch (Exception $e) {
            return 'Unknown';
        }
    }

    private function testSchemaIssues()
    {
        try {
            $issues = [];
            $fixes = [];
            
            // Check for day_to_cancel column in ct_bookings table
            $bookingsColumns = DB::select("SHOW COLUMNS FROM ct_bookings");
            $hasDateToCancel = false;
            
            foreach ($bookingsColumns as $column) {
                if ($column->Field === 'day_to_cancel') {
                    $hasDateToCancel = true;
                    break;
                }
            }
            
            if (!$hasDateToCancel) {
                $issues[] = [
                    'table' => 'ct_bookings',
                    'column' => 'day_to_cancel',
                    'description' => 'Missing day_to_cancel column - required for booking cancellation functionality',
                    'severity' => 'high'
                ];
                
                $fixes[] = [
                    'issue' => 'day_to_cancel column missing',
                    'sql' => 'ALTER TABLE ct_bookings ADD COLUMN day_to_cancel DATE NULL AFTER booking_date_time;',
                    'description' => 'Add day_to_cancel column to ct_bookings table'
                ];
            }
            
            // Check for other potential missing columns
            $expectedColumns = [
                'ct_bookings' => ['cancel_this_day', 'day_to_cancel', 'reject_reason', 'reject_time', 'cancellation_fee'],
                // Add more table/column checks as needed
            ];
            
            foreach ($expectedColumns as $tableName => $columns) {
                try {
                    $existingColumns = DB::select("SHOW COLUMNS FROM {$tableName}");
                    $columnNames = array_column($existingColumns, 'Field');
                    
                    foreach ($columns as $expectedColumn) {
                        if (!in_array($expectedColumn, $columnNames)) {
                            $issues[] = [
                                'table' => $tableName,
                                'column' => $expectedColumn,
                                'description' => "Missing {$expectedColumn} column in {$tableName}",
                                'severity' => 'medium'
                            ];
                        }
                    }
                } catch (Exception $e) {
                    // Table might not exist, skip
                    continue;
                }
            }
            
            return [
                'status' => count($issues) > 0 ? 'issues_found' : 'success',
                'total_issues' => count($issues),
                'issues' => $issues,
                'fixes' => $fixes,
                'message' => count($issues) > 0 ? 'Schema issues detected' : 'No schema issues detected'
            ];
            
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Schema check failed: ' . $e->getMessage()
            ];
        }
    }
} 