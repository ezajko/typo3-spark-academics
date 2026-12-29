<?php

/*
 * This file is part of the "Spark Academics" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) Ernedin Zajko <ezajko@root.ba>
 */

declare(strict_types=1);

namespace RootBa\Academics\Domain\Repository;

/**
 * Repository for StudyProgramVersion entities
 *
 * @author Ernedin Zajko <ezajko@root.ba>
 */
class StudyProgramVersionRepository extends AbstractRepository
{
    protected $defaultOrderings = [
        'academic_year' => \TYPO3\CMS\Extbase\Persistence\QueryInterface::ORDER_DESCENDING,
    ];
}
