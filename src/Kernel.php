<?php

declare(strict_types=1);

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

use function date_default_timezone_set;

class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    public function boot(): void
    {
        // Stored dates are German wall-clock time labelled as UTC (see LocalTime). Hydrated documents and the Twig date
        // filter use the default time zone, which therefore must not depend on the server's configuration.
        date_default_timezone_set('UTC');

        parent::boot();
    }
}
