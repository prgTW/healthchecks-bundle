<?php

declare(strict_types=1);

namespace prgTW\HealthchecksBundle\Command;

use prgTW\HealthchecksBundle\Healthchecks;
use prgTW\HealthchecksBundle\Resolver\ResolverInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class SetupCommand extends Command
{
	/** @var ResolverInterface */
	private $resolver;

	/** @var Healthchecks */
	protected $api;

	/** @var string[] */
	protected $availableChecks;

	public function __construct(Healthchecks $api, ResolverInterface $resolver)
	{
		parent::__construct();

		$this->api      = $api;
		$this->resolver = $resolver;
	}

	/** {@inheritdoc} */
	protected function configure(): void
	{
		parent::configure();
		$this->setName('healthchecks:setup');
		$this->addArgument('check', InputArgument::OPTIONAL | InputArgument::IS_ARRAY, 'Check name(s)');
		$this->setDescription('Setup checks configuration');
	}

	/** {@inheritdoc} */
	protected function execute(InputInterface $input, OutputInterface $output): int
	{
		$checks = $input->getArgument('check') ?: $this->resolver->resolveNames();
		$this->api->setupMany($checks);

		return 0;
	}
}
