<?php

namespace App\Model\Config\Loader;

use Generator;

interface DirReaderInterface
{
    /**
     * @return Generator<string>
     */
    public function getConfigFilePaths(): Generator;
}
