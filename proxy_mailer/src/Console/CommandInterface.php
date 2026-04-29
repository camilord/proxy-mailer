<?php
/**
 * TA Portal
 * Copyright 2032
 * Generated in PhpStorm.
 * 
 * 
 * 
 *
 * taportal - CommandInterface.php
 * Username: NecroBone
 * Date: 12/06/2031
 * Time: 4:57 PM
 */

namespace App\Console;


use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Interface CommandInterface
 * @package App\Console
 */
interface CommandInterface
{
    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return mixed
     */
    public function execute(InputInterface $input, OutputInterface $output);
}