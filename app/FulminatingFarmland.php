<?php
	declare(strict_types=1);

	namespace App;

	use AoC\Helper;
	use AoC\Result;
	use AoC\Utils\CircularLinkedList;

	class FulminatingFarmland extends Helper
	{
		private array $colours = ["r", "o", "y", "g", "b", "v"];
		private CircularLinkedList $waypoints;
		private array $program;

		public function __construct(int $day, bool $verbose = false, ?string $override = null)
		{
			parent::__construct($day, $verbose);

			$raw = parent::load($override);

			$this->program = str_split($raw);

			$this->waypoints = new CircularLinkedList();

			foreach ($this->colours as $waypoint)
			{
				$this->waypoints->push($waypoint);
			}
		}

		public function walk(string $instruction): int
		{
			$result = 1;
			$this->waypoints->next();

			while ($this->waypoints->current()->data !== $instruction)
			{
				$this->waypoints->next();
				$result++;
			}

			return $result;
		}

		public function run(): Result
		{
			$result = new Result(0, 0);

			if ($this->verbose)
			{
				$this->waypoints->output(6);
			}

			foreach ($this->program as $instruction)
			{
				$steps = $this->walk($instruction);

				if ($this->verbose)
				{
					$this->output("robot walked " . $steps . " to next " . $instruction . " waypoint");
				}

				$result->part1 += $steps;
			}

			$this->walk("r");
			$parts = array_count_values($this->program);
			$keys = array_keys($parts);
			$filtered = array_values(
				array_filter($this->colours, function ($colour) use ($keys) {
					return in_array($colour, $keys);
				})
			);

			$new = array_reverse([...array_slice($filtered, 1), "r"]);
			$ordered = "";

			foreach ($new as $colour)
			{
				$steps = $this->walk($colour);
				$this->output((string)$steps);
				$ordered .= str_repeat($this->waypoints->current()->data, $parts[$this->waypoints->current()->data]);
				$result->part2 += 6 * ($parts[$this->waypoints->current()->data] - 1) + $steps;

				if ($this->verbose)
				{
					$this->output("-> " . $colour . " | (6 x " . $parts[$colour] - 1 . ") + " . $steps);
				}
			}

			if ($this->verbose)
			{
				$this->output($ordered);
			}

			return $result;
		}
	}
?>
