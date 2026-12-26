<?php

declare(strict_types=1);

namespace prgTW\HealthchecksBundle\Tests\IO;

use GuzzleHttp\Psr7\Response;
use Http\Discovery\HttpClientDiscovery;
use Http\Discovery\Strategy\MockClientStrategy;
use Http\Mock\Client;
use PHPUnit\Framework\TestCase;
use prgTW\HealthchecksBundle\Tests\Fixtures\TestKernel;

class ChecksTest extends TestCase
{
	public function testEveryFieldOfTheResponseIsRead(): void
	{
		HttpClientDiscovery::prependStrategy(MockClientStrategy::class);

		$httpClient = new Client();
		$httpClient->addResponse(new Response(200, [], json_encode([
			'checks' => [
				[
					'last_ping'  => '2026-01-02T03:04:05+00:00',
					'ping_url'   => 'https://hc.example.test/ping',
					'next_ping'  => '2026-01-02T04:04:05+00:00',
					'grace'      => 600,
					'name'       => 'Simple check',
					'n_pings'    => 7,
					'tags'       => 'simple all',
					'pause_url'  => 'https://hc.example.test/pause',
					'timeout'    => 3600,
					'tz'         => 'UTC',
					'schedule'   => '0 * * * *',
					'status'     => 'up',
					'update_url' => 'https://hc.example.test/update',
				],
			],
		])));

		$kernel = new TestKernel();
		$kernel->boot();

		try
		{
			$api = $kernel->getContainer()->get('test.service_container')->get('healthchecks.api');
			$api->setClient($httpClient);
			$checks = $api->listChecks('example')->getChecks();
		}
		finally
		{
			$kernel->shutdown();
		}

		self::assertCount(1, $checks);
		$check = $checks[0];
		self::assertSame('2026-01-02T03:04:05+00:00', $check->getLastPing()->format(DATE_ATOM));
		self::assertSame('https://hc.example.test/ping', $check->getPingUrl());
		self::assertSame('2026-01-02T04:04:05+00:00', $check->getNextPing()->format(DATE_ATOM));
		self::assertSame(600, $check->getGrace());
		self::assertSame('Simple check', $check->getName());
		self::assertSame(7, $check->getNPings());
		self::assertSame(['simple', 'all'], $check->getTagsAsArray());
		self::assertSame('https://hc.example.test/pause', $check->getPauseUrl());
		self::assertSame(3600, $check->getTimeout());
		self::assertSame('UTC', $check->getTz());
		self::assertSame('0 * * * *', $check->getSchedule());
		self::assertSame('up', $check->getStatus());
		self::assertSame('https://hc.example.test/update', $check->getUpdateUrl());
	}
}
