<?php

declare(strict_types=1);

namespace MyTraceLight\MyTraceLightBundle\Tests\Command;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use MyTraceLight\ClientInterface;
use MyTraceLight\EventId;
use MyTraceLight\Options;
use MyTraceLight\MyTraceLightBundle\Command\MyTraceLightTestCommand;
use MyTraceLight\State\HubInterface;
use Symfony\Bridge\PhpUnit\ExpectDeprecationTrait;
use Symfony\Component\Console\Tester\CommandTester;

final class MyTraceLightTestCommandTest extends TestCase
{
    use ExpectDeprecationTrait;

    /**
     * @var HubInterface&MockObject
     */
    private $hub;

    /**
     * @var ClientInterface&MockObject
     */
    private $client;

    /**
     * @var CommandTester
     */
    private $command;

    protected function setUp(): void
    {
        parent::setUp();

        $this->hub = $this->createMock(HubInterface::class);
        $this->client = $this->createMock(ClientInterface::class);
        $this->command = new CommandTester(new MyTraceLightTestCommand($this->hub));
    }

    public function testExecute(): void
    {
        $lastEventId = EventId::generate();

        $this->client->expects($this->once())
            ->method('getOptions')
            ->willReturn(new Options(['dsn' => 'https://public:secret@example.com/mytracelight/1']));

        $this->hub->expects($this->once())
            ->method('getClient')
            ->willReturn($this->client);

        $this->hub->expects($this->once())
            ->method('captureMessage')
            ->with('This is a test message from the MyTraceLight bundle')
            ->willReturn($lastEventId);

        $exitCode = $this->command->execute([]);
        $output = $this->command->getDisplay();

        $this->assertSame(0, $exitCode);
        $this->assertStringContainsString('DSN correctly configured in the current client', $output);
        $this->assertStringContainsString('Sending test message...', $output);
        $this->assertStringContainsString("Message sent successfully with ID $lastEventId", $output);
    }

    public function testExecuteFailsDueToMissingDSN(): void
    {
        $this->client->expects($this->once())
            ->method('getOptions')
            ->willReturn(new Options());

        $this->hub->expects($this->once())
            ->method('getClient')
            ->willReturn($this->client);

        $exitCode = $this->command->execute([]);
        $output = $this->command->getDisplay();

        $this->assertSame(1, $exitCode);
        $this->assertStringContainsString('No DSN configured in the current client, please check your configuration', $output);
        $this->assertStringContainsString('To debug further, try bin/console debug:config mytracelight', $output);
    }

    public function testExecuteFailsDueToMessageNotSent(): void
    {
        $this->client->expects($this->once())
            ->method('getOptions')
            ->willReturn(new Options(['dsn' => 'https://public:secret@example.com/mytracelight/1']));

        $this->hub->expects($this->once())
            ->method('getClient')
            ->willReturn($this->client);

        $this->hub->expects($this->once())
            ->method('captureMessage')
            ->with('This is a test message from the MyTraceLight bundle')
            ->willReturn(null);

        $exitCode = $this->command->execute([]);
        $output = $this->command->getDisplay();

        $this->assertSame(1, $exitCode);
        $this->assertStringContainsString('DSN correctly configured in the current client', $output);
        $this->assertStringContainsString('Sending test message...', $output);
        $this->assertStringContainsString('Message not sent!', $output);
        $this->assertStringContainsString('Check your DSN or your before_send callback if used', $output);
    }

    public function testExecuteFailsDueToMissingClient(): void
    {
        $this->hub->expects($this->once())
            ->method('getClient')
            ->willReturn(null);

        $exitCode = $this->command->execute([]);
        $output = $this->command->getDisplay();

        $this->assertSame(1, $exitCode);
        $this->assertStringContainsString('No client found', $output);
        $this->assertStringContainsString('Your DSN is probably missing, check your configuration', $output);
    }

    /**
     * @group legacy
     */
    public function testConstructorTriggersDeprecationErrorIfHubIsNotPassedToConstructor(): void
    {
        $this->expectDeprecation('Not passing an instance of the "MyTraceLight\State\HubInterface" interface as argument of the constructor is deprecated since version 4.12 and will not work since version 5.0.');

        new MyTraceLightTestCommand();
    }
}
