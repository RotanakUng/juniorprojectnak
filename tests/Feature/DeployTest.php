<?php

namespace App\Http\Controllers {
    // Stand-ins for the shell functions DeployController calls, so that no test
    // can ever run a real deployment. PHP picks these over the global ones.
    function exec($command, &$output = null, &$resultCode = null)
    {
        \Tests\Feature\DeployTest::$commands[] = $command;
        $output = [];
        $resultCode = 0;

        return '';
    }

    function shell_exec($command)
    {
        \Tests\Feature\DeployTest::$commands[] = $command;

        return null;
    }
}

namespace Tests\Feature {
    use Tests\TestCase;

    class DeployTest extends TestCase
    {
        /** @var string[] Shell commands the controller tried to run. */
        public static array $commands = [];

        protected function setUp(): void
        {
            parent::setUp();
            self::$commands = [];
            config(['services.deploy.password' => 'correct-test-password']);
        }

        public function test_deploy_page_can_be_rendered(): void
        {
            $response = $this->get('/deploy');

            $response->assertStatus(200);
            $response->assertViewIs('deploy');
            $response->assertSee('Deploy App');
        }

        public function test_deploy_fails_without_password(): void
        {
            $response = $this->postJson('/deploy', []);

            $response->assertStatus(422);
            $response->assertJson([
                'success' => false,
                'message' => 'Password is required.',
            ]);
            $this->assertSame([], self::$commands);
        }

        public function test_deploy_fails_with_invalid_password(): void
        {
            foreach (['wrong-password-123', 'nakdeploy2026'] as $password) {
                $response = $this->postJson('/deploy', ['password' => $password]);

                $response->assertStatus(403);
                $response->assertJson([
                    'success' => false,
                    'message' => 'Invalid deployment password.',
                ]);
            }
            $this->assertSame([], self::$commands);
        }

        public function test_deploy_rejects_non_string_password(): void
        {
            $this->postJson('/deploy', ['password' => ['a']])->assertStatus(422);
            $this->assertSame([], self::$commands);
        }

        public function test_deploy_is_disabled_when_no_password_is_configured(): void
        {
            foreach ([null, ''] as $unset) {
                config(['services.deploy.password' => $unset]);

                $this->postJson('/deploy', ['password' => 'nakdeploy2026'])->assertStatus(503);
            }
            $this->assertSame([], self::$commands);
        }

        public function test_deploy_runs_with_correct_password(): void
        {
            $response = $this->postJson('/deploy', ['password' => 'correct-test-password']);

            $response->assertStatus(200);
            $response->assertJson(['success' => true]);
            $this->assertStringContainsString('pull origin master', implode("\n", self::$commands));
        }

        public function test_deploy_attempts_are_rate_limited(): void
        {
            for ($i = 0; $i < 5; $i++) {
                $this->postJson('/deploy', ['password' => 'wrong'])->assertStatus(403);
            }

            $this->postJson('/deploy', ['password' => 'correct-test-password'])->assertStatus(429);
            $this->assertSame([], self::$commands);
        }
    }
}
