<?php
declare(strict_types=1);


namespace Symfony\AI\Platform\Bridge\Smartbrew;

use Symfony\AI\Platform\Contract;

class SmartbrewContract extends Contract {
    public static function create(array $normalizers = []): Contract
    {
        return parent::create($normalizers);
    }
}
