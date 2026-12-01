<?php
	declare(strict_types=1);

	namespace App;

	use AoC\Helper;
	use AoC\Result;

 	class DustyShed extends Helper
	{
		private array $data;

		public function __construct(int $day, bool $verbose = false, ?string $override = null)
		{
			parent::__construct($day, $verbose);

			$raw = parent::load($override);

			$this->data = explode(PHP_EOL, $raw);
		}

		public function run(): Result
		{
			$result = new Result(0, 0);

			$counts = array_count_values($this->data);
			asort($counts);
			$keys = array_keys($counts);

			$result->part1 = array_product(array_slice($keys, -3));
			$result->part2 = array_product(array_slice($keys, 0, 3));

			return $result;
		}
	}
?>
