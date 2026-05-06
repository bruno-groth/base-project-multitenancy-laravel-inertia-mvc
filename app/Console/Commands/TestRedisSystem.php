<?php

namespace App\Console\Commands;

use App\Jobs\TestRedisJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class TestRedisSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'redis:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Redis connection, cache, and queue system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔥 Testing Redis System...');
        $this->newLine();

        // Test 1: Redis Connection
        $this->testRedisConnection();
        
        // Test 2: Cache System  
        $this->testCacheSystem();
        
        // Test 3: Queue System
        $this->testQueueSystem();
        
        $this->newLine();
        $this->info('✅ Redis system test completed!');
        
        return 0;
    }

    private function testRedisConnection(): void
    {
        $this->info('🔌 Testing Redis Connection...');
        
        try {
            $result = Redis::ping();
            if ($result) {
                $this->line('  ✅ Redis connection: SUCCESS');
                $this->line('  📊 Redis info: ' . Redis::info('server')['redis_version']);
            } else {
                $this->error('  ❌ Redis connection: FAILED');
            }
        } catch (\Exception $e) {
            $this->error('  ❌ Redis connection error: ' . $e->getMessage());
        }
    }

    private function testCacheSystem(): void
    {
        $this->info('💾 Testing Cache System...');
        
        try {
            $testKey = 'redis_test_' . time();
            $testValue = 'Redis cache test value';
            
            // Set cache
            Cache::put($testKey, $testValue, 60);
            $this->line('  ✅ Cache SET: SUCCESS');
            
            // Get cache
            $retrievedValue = Cache::get($testKey);
            if ($retrievedValue === $testValue) {
                $this->line('  ✅ Cache GET: SUCCESS');
            } else {
                $this->error('  ❌ Cache GET: FAILED');
            }
            
            // Delete cache
            Cache::forget($testKey);
            if (!Cache::has($testKey)) {
                $this->line('  ✅ Cache DELETE: SUCCESS');
            } else {
                $this->error('  ❌ Cache DELETE: FAILED');
            }
            
        } catch (\Exception $e) {
            $this->error('  ❌ Cache system error: ' . $e->getMessage());
        }
    }

    private function testQueueSystem(): void
    {
        $this->info('⚡ Testing Queue System...');
        
        try {
            // Dispatch test jobs
            $testMessage = 'Test from command at ' . now()->toDateTimeString();
            
            $this->line('  📤 Dispatching test jobs...');
            
            TestRedisJob::dispatch($testMessage . ' #1');
            TestRedisJob::dispatch($testMessage . ' #2')->delay(now()->addSeconds(5));
            TestRedisJob::dispatch($testMessage . ' #3')->onQueue('high');
            
            $this->line('  ✅ Jobs dispatched successfully!');
            $this->line('  📋 Queue driver: ' . config('queue.default'));
            $this->line('  🔄 Jobs will be processed by queue workers');
            
        } catch (\Exception $e) {
            $this->error('  ❌ Queue system error: ' . $e->getMessage());
        }
    }
}
