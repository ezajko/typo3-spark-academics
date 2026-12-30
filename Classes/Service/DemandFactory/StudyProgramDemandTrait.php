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

namespace RootBa\Academics\Service\DemandFactory;

use RootBa\Academics\Domain\Model\Dto\StudyProgramDemand;

/**
 * Trait for creating StudyProgramDemand objects from settings
 * 
 * @author Ernedin Zajko <ezajko@root.ba>
 */
trait StudyProgramDemandTrait
{
    /**
     * Create a StudyProgramDemand from settings and request filter
     * 
     * @param array $settings Plugin settings from FlexForm/TypoScript
     * @param array $requestFilter Filter values from frontend request
     * @return StudyProgramDemand
     */
    public function createStudyProgramDemand(array $settings, array $requestFilter = []): StudyProgramDemand
    {
        $demand = new StudyProgramDemand();
        $this->applyCommonSettings($demand, $settings, $requestFilter);
        
        // Merge settings filter with request filter (request takes priority)
        $filter = array_merge($settings['filter'] ?? [], $requestFilter);
        
        // Organization filter
        if (!empty($filter['organization'])) {
            $demand->setOrganization((int)$filter['organization']);
        }
        
        // Study Cycle filter
        if (!empty($filter['studyCycle'])) {
            $demand->setStudyCycle((int)$filter['studyCycle']);
        }
        
        // Study Type filter
        if (!empty($filter['studyType']) || !empty($filter['study_type'])) {
            $demand->setStudyType((int)($filter['studyType'] ?? $filter['study_type']));
        }
        
        // Mode of Study filter
        if (!empty($filter['modeOfStudy']) || !empty($filter['mode_of_study'])) {
            $demand->setModeOfStudy((int)($filter['modeOfStudy'] ?? $filter['mode_of_study']));
        }
        
        // Language filter
        if (!empty($filter['language'])) {
            $demand->setLanguage((int)$filter['language']);
        }

        // Active/inactive filter (explicit "0" must be applied, not skipped)
        if (isset($filter['isActive']) && $filter['isActive'] !== '') {
            $demand->setIsActive((bool)$filter['isActive']);
        }
        
        // Selected Study Programs (explicit selection from FlexForm group field)
        if (!empty($settings['select']['studyprogram'])) {
            $selectedUids = $this->parseGroupFieldUids($settings['select']['studyprogram']);
            $demand->setSelectedUids($selectedUids);
        }
        
        return $demand;
    }
}
