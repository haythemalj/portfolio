<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgentDeskKitTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_desk_kit_page_is_a_free_noindex_download()
    {
        $response = $this->get('/agent-desk-kit');
        $response->assertOk();
        $html = $response->getContent();

        $this->assertStringContainsString('<meta name="robots" content="noindex">', $html);
        $this->assertStringContainsString('Claude Agent Desk Kit', $html);
        $this->assertStringContainsString('href="/downloads/claude-agent-desk-kit.zip"', $html);
        $this->assertStringContainsString('href="/downloads/Agent-Desk-Setup-Guide.pdf"', $html);
        $this->assertStringContainsString('download="claude-agent-desk-kit.zip"', $html);
        $this->assertStringContainsString('download="Agent-Desk-Setup-Guide.pdf"', $html);
        $this->assertStringContainsString('href="/demos/ai-operations-desk/"', $html);
        $this->assertStringContainsString('href="/#contact"', $html);
        $this->assertStringContainsString('https://www.instagram.com/ah_web_design/', $html);
        $this->assertStringContainsString('Not affiliated with Anthropic. Claude and Claude Code are trademarks of Anthropic.', $html);
        $this->assertStringContainsString('The Agent Control Desk dashboard and the copy-paste agents work with a free Claude account.', $html);
        $this->assertStringContainsString('Claude Pro (or higher, or API credits) unlocks Claude Code, so the six agents can run as Claude Code agents and work with your Gmail.', $html);
        $this->assertStringContainsString('connect your own apps, such as email and calendar', $html);
        $this->assertStringContainsString('You start each task.', $html);
        $this->assertStringNotContainsString('runs the agents automatically', $html);
        $this->assertStringNotContainsString('automatic mode', $html);
        $this->assertStringContainsString('The Agent Control Desk dashboard included in the kit.', $html);
        $this->assertStringNotContainsString('offline preview', $html);
        $this->assertStringNotContainsString('Your own Claude account with Claude Code.', $html);
        $this->assertStringContainsString('.crumbs a{display:inline-block;min-height:44px;min-width:44px', $html);
        $this->assertStringContainsString('text-align:center', $html);
        $this->assertStringContainsString('copy-paste versions of those 6 agents for free Claude', $html);
        $this->assertStringContainsString('nine-page PDF setup guide', $html);
        $this->assertStringContainsString('PDF, nine pages', $html);
        $this->assertStringContainsString('1.4 MB', $html);
        $this->assertStringContainsString('1.5 MB', $html);
        $this->assertStringNotContainsString('eight-page', $html);
        $this->assertStringNotContainsString('eight pages', $html);
        $this->assertStringNotContainsString('8-page', $html);

        $zip = public_path('downloads/claude-agent-desk-kit.zip');
        $pdf = public_path('downloads/Agent-Desk-Setup-Guide.pdf');
        $this->assertFileExists($zip);
        $this->assertFileExists($pdf);
        $this->assertSame(1420967, filesize($zip));
        $this->assertSame(1537880, filesize($pdf));
        $this->assertSame('0e1fd024adaede96c7e95d4e7f1dfdcb5ece38a0c28ba6bb0fb3ffeac520cb69', hash_file('sha256', $zip));
        $this->assertSame('68ad2364ff4814093872e0bb2757d0bb71da4e5517927643835cedb6736ca70a', hash_file('sha256', $pdf));

        $this->assertStringNotContainsString('$', $html);
        $this->assertStringNotContainsString('€', $html);
        $this->assertStringNotContainsString(config('portfolio.whatsapp'), $html);
        $this->assertStringNotContainsString('wa.me', $html);

        // Phone checks look at visible markup. Shared layout scripts include a
        // cookie max-age, which is not a phone number.
        $visible = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', '', $html);
        $this->assertDoesNotMatchRegularExpression('/\d{8,}/', $visible);
        $this->assertDoesNotMatchRegularExpression('/\+\d[\d\s().-]{6,}\d/', $visible);
        $this->assertDoesNotMatchRegularExpression('/\btel:/i', $visible);

        $this->assertStringNotContainsString('/agent-desk-kit', file_get_contents(public_path('sitemap.xml')));
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringNotContainsString('/agent-desk-kit', $home);
        $navStart = strpos($html, '<nav aria-label="Main menu">');
        $this->assertNotFalse($navStart);
        $nav = substr($html, $navStart, strpos($html, '</nav>', $navStart) - $navStart);
        $this->assertStringNotContainsString('/agent-desk-kit', $nav);
    }

    public function test_production_router_serves_downloads_with_noindex_and_keeps_other_routes()
    {
        $this->assertFileDoesNotExist(public_path('.htaccess'));
        $router = file_get_contents(base_path('server.php'));
        $this->assertStringContainsString("strpos(\$uri, '/downloads/') === 0", $router);
        $this->assertStringContainsString('X-Robots-Tag: noindex', $router);
        $this->assertStringContainsString('return false;', $router);

        $port = 18000 + random_int(100, 800);
        $command = sprintf(
            'php -S 127.0.0.1:%d -t %s %s',
            $port,
            escapeshellarg(public_path()),
            escapeshellarg(base_path('server.php'))
        );
        $process = proc_open($command, [
            0 => ['pipe', 'r'],
            1 => ['file', storage_path('logs/agent-desk-kit-server.log'), 'a'],
            2 => ['file', storage_path('logs/agent-desk-kit-server.log'), 'a'],
        ], $pipes, base_path());
        $this->assertIsResource($process);

        try {
            $ready = false;
            for ($i = 0; $i < 40; $i++) {
                $probe = @fsockopen('127.0.0.1', $port, $errno, $errstr, 0.2);
                if (is_resource($probe)) {
                    fclose($probe);
                    $ready = true;
                    break;
                }
                usleep(50000);
            }
            $this->assertTrue($ready, 'php -S did not start');

            foreach ([
                '/downloads/claude-agent-desk-kit.zip' => ['application/zip', filesize(public_path('downloads/claude-agent-desk-kit.zip'))],
                '/downloads/Agent-Desk-Setup-Guide.pdf' => ['application/pdf', filesize(public_path('downloads/Agent-Desk-Setup-Guide.pdf'))],
            ] as $path => [$type, $length]) {
                $headers = $this->curlHead('http://127.0.0.1:'.$port.$path);
                $this->assertSame(200, $headers['status'], $path);
                $this->assertSame($type, $headers['content-type'], $path);
                $this->assertSame((string) $length, $headers['content-length'], $path);
                $this->assertSame('noindex', $headers['x-robots-tag'], $path);
            }

            $page = $this->curlHead('http://127.0.0.1:'.$port.'/agent-desk-kit');
            $this->assertSame(200, $page['status']);

            $about = $this->curlHead('http://127.0.0.1:'.$port.'/about');
            $this->assertSame(302, $about['status']);
            $this->assertSame('/cv', parse_url($about['location'], PHP_URL_PATH));

            $logo = $this->curlHead('http://127.0.0.1:'.$port.'/logo.png');
            $this->assertSame(200, $logo['status']);
            $this->assertArrayNotHasKey('x-robots-tag', $logo);
        } finally {
            proc_terminate($process);
            proc_close($process);
        }
    }

    /** @return array{status:int,content-type?:string,content-length?:string,x-robots-tag?:string,location?:string} */
    private function curlHead(string $url): array
    {
        $raw = shell_exec('curl -sI '.escapeshellarg($url));
        $this->assertNotEmpty($raw, $url);
        $lines = preg_split("/\r\n|\n|\r/", trim($raw));
        $this->assertMatchesRegularExpression('/^HTTP\/\S+\s+(\d+)/', $lines[0], $url);
        preg_match('/^HTTP\/\S+\s+(\d+)/', $lines[0], $status);
        $headers = ['status' => (int) $status[1]];
        foreach (array_slice($lines, 1) as $line) {
            if (! str_contains($line, ':')) {
                continue;
            }
            [$name, $value] = explode(':', $line, 2);
            $headers[strtolower(trim($name))] = trim($value);
        }

        return $headers;
    }
}
