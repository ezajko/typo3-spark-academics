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

namespace RootBa\Academics\Controller;

use RootBa\Academics\Domain\Model\Course;
use RootBa\Academics\Domain\Model\Curriculum;
use RootBa\Academics\Domain\Model\Organization;
use RootBa\Academics\Domain\Model\Person;
use RootBa\Academics\Domain\Model\Project;
use RootBa\Academics\Domain\Model\StudyProgram;
use RootBa\Academics\Domain\Repository\AcademicRankRepository;
use RootBa\Academics\Domain\Repository\AcademicTitleRepository;
use RootBa\Academics\Domain\Repository\PersonTypeRepository;
use RootBa\Academics\Domain\Repository\CourseCategoryRepository;
use RootBa\Academics\Domain\Repository\CourseRepository;
use RootBa\Academics\Domain\Repository\FundingProgramRepository;
use RootBa\Academics\Domain\Repository\LanguageRepository;
use RootBa\Academics\Domain\Repository\ModeOfStudyRepository;
use RootBa\Academics\Domain\Repository\OrganizationRepository;
use RootBa\Academics\Domain\Repository\OrganizationTypeRepository;
use RootBa\Academics\Domain\Repository\PersonRepository;
use RootBa\Academics\Domain\Repository\ProjectRepository;
use RootBa\Academics\Domain\Repository\ProjectPersonRepository;
use RootBa\Academics\Domain\Repository\ProjectStatusRepository;
use RootBa\Academics\Domain\Repository\ProjectTypeRepository;
use RootBa\Academics\Domain\Repository\ScientificFieldRepository;
use RootBa\Academics\Domain\Repository\StudyCycleRepository;
use RootBa\Academics\Domain\Repository\StudyProgramRepository;
use RootBa\Academics\Domain\Repository\StudyTypeRepository;
use RootBa\Academics\PageTitle\AcademicPageTitleProvider;
use RootBa\Academics\Service\DemandFactory;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use TYPO3\CMS\Core\Http\PropagateResponseException;
use TYPO3\CMS\Core\Pagination\SlidingWindowPagination;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\CMS\Extbase\Pagination\QueryResultPaginator;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

/**
 * Frontend controller for displaying academic entities
 * 
 * Handles listing and detail views for Person, Course, Project, StudyProgram, and Organization.
 * Uses DemandFactory for creating entity-specific demand objects.
 *
 * @author Ernedin Zajko <ezajko@root.ba>
 */
class AcademicController extends ActionController
{
    // Core entity repositories
    protected OrganizationRepository $organizationRepository;
    protected CourseRepository $courseRepository;
    protected StudyProgramRepository $studyProgramRepository;
    protected ProjectRepository $projectRepository;
    protected ProjectPersonRepository $projectPersonRepository;
    protected PersonRepository $personRepository;
    
    // Lookup repositories for filter dropdowns
    protected OrganizationTypeRepository $organizationTypeRepository;
    protected ProjectStatusRepository $projectStatusRepository;
    protected ProjectTypeRepository $projectTypeRepository;
    protected FundingProgramRepository $fundingProgramRepository;
    protected ScientificFieldRepository $scientificFieldRepository;
    protected CourseCategoryRepository $courseCategoryRepository;
    protected StudyCycleRepository $studyCycleRepository;
    protected LanguageRepository $languageRepository;
    protected StudyTypeRepository $studyTypeRepository;
    protected ModeOfStudyRepository $modeOfStudyRepository;
    protected AcademicRankRepository $academicRankRepository;
    protected AcademicTitleRepository $academicTitleRepository;
    protected PersonTypeRepository $personTypeRepository;

    // Demand factory for creating entity-specific demands
    protected DemandFactory $demandFactory;

    // Page title provider for detail views
    protected AcademicPageTitleProvider $academicPageTitleProvider;

    protected ResponseFactoryInterface $responseFactory;
    protected StreamFactoryInterface $streamFactory;

    public function __construct(
        OrganizationRepository $organizationRepository,
        CourseRepository $courseRepository,
        StudyProgramRepository $studyProgramRepository,
        ProjectRepository $projectRepository,
        ProjectPersonRepository $projectPersonRepository,
        PersonRepository $personRepository,
        OrganizationTypeRepository $organizationTypeRepository,
        ProjectStatusRepository $projectStatusRepository,
        ProjectTypeRepository $projectTypeRepository,
        FundingProgramRepository $fundingProgramRepository,
        ScientificFieldRepository $scientificFieldRepository,
        CourseCategoryRepository $courseCategoryRepository,
        StudyCycleRepository $studyCycleRepository,
        LanguageRepository $languageRepository,
        StudyTypeRepository $studyTypeRepository,
        ModeOfStudyRepository $modeOfStudyRepository,
        AcademicRankRepository $academicRankRepository,
        AcademicTitleRepository $academicTitleRepository,
        PersonTypeRepository $personTypeRepository,
        DemandFactory $demandFactory,
        AcademicPageTitleProvider $academicPageTitleProvider,
        ResponseFactoryInterface $responseFactory,
        StreamFactoryInterface $streamFactory
    ) {
        $this->organizationRepository = $organizationRepository;
        $this->courseRepository = $courseRepository;
        $this->studyProgramRepository = $studyProgramRepository;
        $this->projectRepository = $projectRepository;
        $this->projectPersonRepository = $projectPersonRepository;
        $this->personRepository = $personRepository;
        $this->organizationTypeRepository = $organizationTypeRepository;
        $this->projectStatusRepository = $projectStatusRepository;
        $this->projectTypeRepository = $projectTypeRepository;
        $this->fundingProgramRepository = $fundingProgramRepository;
        $this->scientificFieldRepository = $scientificFieldRepository;
        $this->courseCategoryRepository = $courseCategoryRepository;
        $this->studyCycleRepository = $studyCycleRepository;
        $this->languageRepository = $languageRepository;
        $this->studyTypeRepository = $studyTypeRepository;
        $this->modeOfStudyRepository = $modeOfStudyRepository;
        $this->academicRankRepository = $academicRankRepository;
        $this->academicTitleRepository = $academicTitleRepository;
        $this->personTypeRepository = $personTypeRepository;
        $this->demandFactory = $demandFactory;
        $this->academicPageTitleProvider = $academicPageTitleProvider;
        $this->responseFactory = $responseFactory;
        $this->streamFactory = $streamFactory;
    }

    /**
     * Generic list action with filtering support
     * 
     * @param int $currentPage Current page for pagination
     * @param array|null $filter User-submitted filters from frontend form
     */
    public function listAction(int $currentPage = 1, ?array $filter = null): ResponseInterface
    {
        // Post/Redirect/Get: avoid leaving a POST entry in browser history
        if ($this->request->getMethod() === 'POST') {
            $arguments = [];
            if (!empty($filter)) {
                $arguments['filter'] = $filter;
            }
            return $this->redirect('list', null, null, $arguments);
        }
        return $this->dispatchListAction($this->settings, $currentPage, $filter);
    }

    public function listAllAction(int $currentPage = 1): ResponseInterface
    {
        return $this->dispatchListAction($this->settings, $currentPage);
    }

    public function listSelectedAction(int $currentPage = 1): ResponseInterface
    {
        return $this->dispatchListAction($this->settings, $currentPage);
    }

    public function listFilteredAction(int $currentPage = 1): ResponseInterface
    {
        return $this->dispatchListAction($this->settings, $currentPage);
    }

    /**
     * Central dispatch method for list actions
     * 
     * Uses DemandFactory to create entity-specific demand objects and
     * delegates to the appropriate repository.
     * 
     * @param array $settings Plugin settings from FlexForm
     * @param int $currentPage Current page for pagination
     * @param array|null $filter User-submitted filters from frontend form
     */
    protected function dispatchListAction(array $settings, int $currentPage = 1, ?array $filter = null): ResponseInterface
    {
        // The same page can host both the List and Show plugins (e.g. /studij/programi).
        // Do not render the catalogue when the request is rendering a program detail.
        $queryParams = isset($GLOBALS['TYPO3_REQUEST']) ? $GLOBALS['TYPO3_REQUEST']->getQueryParams() : [];
        if (!empty($queryParams['tx_academics_show'])) {
            return $this->htmlResponse('');
        }

        $entityType = $settings['entityType'] ?? 'Organization';
        
        // Use filter from action argument (POST) - empty array if not provided
        $requestFilter = $filter ?? [];

        // Create entity-specific demand using factory
        $demand = $this->demandFactory->createDemand($entityType, $settings, $requestFilter);
        
        // Get repository and execute query
        $repository = $this->getRepositoryForEntity($entityType);
        $items = $repository->findByDemand($demand);

        // Preserve explicit selection order for Person Portrait grids (e.g. chronological Deans)
        if ($entityType === 'Person'
            && ($settings['view']['viewType']['person'] ?? '') === 'Portrait'
            && $demand->hasSelectedUids()
        ) {
            $orderMap = array_flip(array_map('intval', $demand->getSelectedUids()));
            $sorted = $items->toArray();
            usort($sorted, static function ($a, $b) use ($orderMap): int {
                $uidA = (int)($a->_getProperty('_localizedUid') ?: $a->getUid());
                $uidB = (int)($b->_getProperty('_localizedUid') ?: $b->getUid());
                return ($orderMap[$uidA] ?? ($orderMap[$a->getUid()] ?? PHP_INT_MAX))
                    <=> ($orderMap[$uidB] ?? ($orderMap[$b->getUid()] ?? PHP_INT_MAX));
            });
            $items = $sorted;
        }
        
        // Assign filter lookup data for frontend forms
        $this->assignFilterLookupData($entityType, $requestFilter);
        
        // Handle pagination
        $this->applyPagination($items, $settings, $currentPage);

        // Assign common view variables
        $this->view->assign('entityType', $entityType);
        $this->view->assign('detailPid', $this->resolveDetailPid($entityType, $settings));
        $this->view->assign('settings', $settings);

        return $this->htmlResponse();
    }

    /**
     * Get the appropriate repository for an entity type
     */
    protected function getRepositoryForEntity(string $entityType): object
    {
        return match ($entityType) {
            'Person' => $this->personRepository,
            'Project' => $this->projectRepository,
            'Course' => $this->courseRepository,
            'StudyProgram' => $this->studyProgramRepository,
            'Organization' => $this->organizationRepository,
            default => throw new \InvalidArgumentException("Unknown entity type: $entityType"),
        };
    }

    /**
     * Assign filter lookup data for frontend filter forms
     */
    protected function assignFilterLookupData(string $entityType, array $filter): void
    {
        // Common: always assign filter values and organizations
        $this->view->assign('filter', $filter);
        $this->view->assign('availableOrganizations', $this->organizationRepository->findAll());

        // Entity-specific lookup data
        match ($entityType) {
            'Person' => $this->view->assignMultiple([
                'availableRanks' => $this->academicRankRepository->findAll(),
                'availableTitles' => $this->academicTitleRepository->findAll(),
                'availablePersonTypes' => $this->personTypeRepository->findAll(),
            ]),
            'Project' => $this->view->assignMultiple([
                'availableStatuses' => $this->projectStatusRepository->findAll(),
                'availableTypes' => $this->projectTypeRepository->findAll(),
                'availablePrograms' => $this->fundingProgramRepository->findAll(),
                'availableFields' => $this->scientificFieldRepository->findBy(['level' => 2]),
            ]),
            'Course' => $this->view->assignMultiple([
                'availableCategories' => $this->courseCategoryRepository->findAll(),
                'availableCycles' => $this->studyCycleRepository->findAll(),
                'availableFields' => $this->scientificFieldRepository->findBy(['level' => 2]),
            ]),
            'StudyProgram' => $this->view->assignMultiple([
                'availableCycles' => $this->studyCycleRepository->findAll(),
                'availableStudyTypes' => $this->studyTypeRepository->findAll(),
                'availableModes' => $this->modeOfStudyRepository->findAll(),
                'availableLanguages' => $this->languageRepository->findAll(),
            ]),
            'Organization' => $this->view->assignMultiple([
                'availableTypes' => $this->organizationTypeRepository->findAll(),
            ]),
            default => null,
        };
    }

    /**
     * Apply pagination to query results
     */
    protected function applyPagination($items, array $settings, int $currentPage): void
    {
        $viewSettings = $settings['view'] ?? [];
        $paginationSettings = $viewSettings['pagination'] ?? [];
        
        $itemsPerPage = (int)($paginationSettings['itemsPerPage'] ?? 10);
        if ($itemsPerPage < 0) {
            $itemsPerPage = 10;
        }
        
        if ($itemsPerPage === 0) {
            // Show all items without pagination
            $this->view->assign('pagination', null);
            $this->view->assign('paginator', null);
            $this->view->assign('items', $items);
        } else {
            // Normal pagination
            $paginator = new QueryResultPaginator($items, $currentPage, $itemsPerPage);
            $pagination = new SlidingWindowPagination($paginator, 5);

            $this->view->assign('pagination', $pagination);
            $this->view->assign('paginator', $paginator);
            $this->view->assign('items', $paginator->getPaginatedItems());
        }
    }

    /**
     * Show action for displaying a single entity
     * Accepts Organization (unified) plus core entities: Course, StudyProgram, Project, Person
     */
    public function showAction(
        ?Organization $organization = null,
        ?Course $course = null,
        ?StudyProgram $studyProgram = null,
        ?Project $project = null,
        ?Person $person = null
    ): ResponseInterface {
        $args = array_filter(get_defined_vars());
        $item = reset($args); // Get first non-null argument
        $entityType = '';
        
        if ($item) {
            $key = key($args);
            if ($key) {
                $entityType = ucfirst($key);
            }
        }

        if (!$item) {
            // Try to resolve from settings (Static Selection)
            $entityType = $this->settings['entityType'] ?? '';
            if ($entityType) {
                $suffix = strtolower($entityType);
                $uid = $this->settings['select'][$suffix] ?? $this->settings['select.' . $suffix] ?? 0;
                
                if ($uid) {
                    $repository = $this->getRepositoryForEntity($entityType);
                    $item = $repository->findByUid((int)$uid);
                }
                // If item found, update entityType to Clean Class Name for consistency
                if ($item) {
                    $entityType = (new \ReflectionClass($item))->getShortName();
                }
            }
        }

        if (!$item) { 
            $item = null;
            $entityType = 'unknown';
        } elseif (!isset($entityType) || $entityType === 'unknown') {
            // Fallback if entityType wasn't set above (though it should be)
            $entityType = (new \ReflectionClass($item))->getShortName();
        }

        if ($item !== null) {
            $title = match (true) {
                $item instanceof Person => $item->getFullName(),
                $item instanceof Organization,
                $item instanceof Course,
                $item instanceof StudyProgram,
                $item instanceof Project => $item->getTitle(),
                default => '',
            };
            if ($title !== '') {
                $this->academicPageTitleProvider->setTitle($title);
            }
        }

        if ($item instanceof Person) {
            $this->loadProjectsForPerson($item);
        }

        $this->view->assign('item', $item);
        $documents = $this->collectStudyProgramDocuments($item);
        $this->view->assign('documents', $documents);
        $this->view->assign('entityType', $entityType);
        $this->view->assign('detailPid', $this->resolveDetailPid($entityType, $this->settings));
        $this->view->assign('personDetailPid', $this->resolveDetailPid('Person'));
        $this->view->assign('projectDetailPid', $this->resolveDetailPid('Project'));
        $this->view->assign('settings', $this->settings);

        return $this->htmlResponse();
    }

    /**
     * Collect curriculum documents of a study program for the sidebar.
     *
     * @return array<int, Curriculum>
     */
    protected function collectStudyProgramDocuments(?object $item): array
    {
        if (!$item instanceof StudyProgram) {
            return [];
        }

        $documents = [];
        foreach ($item->getVersions() ?? [] as $version) {
            foreach ($version->getCurricula() ?? [] as $curriculum) {
                if ($curriculum->getDocument() !== null) {
                    $documents[$curriculum->getUid()] = $curriculum;
                }
            }
        }
        if ($documents === []) {
            foreach ($item->getCurricula() ?? [] as $curriculum) {
                if ($curriculum->getDocument() !== null) {
                    $documents[$curriculum->getUid()] = $curriculum;
                }
            }
        }
        return array_values($documents);
    }

    /**
     * Serve a StudyProgram curriculum PDF through TYPO3 (avoids direct /fileadmin/*.pdf redirects).
     */
    public function downloadCurriculumAction(?Curriculum $curriculum = null): ResponseInterface
    {
        if ($curriculum === null) {
            throw new PropagateResponseException($this->responseFactory->createResponse(404));
        }

        $fileReference = $curriculum->getDocument();
        if ($fileReference === null) {
            throw new PropagateResponseException($this->responseFactory->createResponse(404));
        }

        $originalFile = $fileReference->getOriginalResource()->getOriginalFile();
        $filename = str_replace('"', '', $originalFile->getName());

        $response = $this->responseFactory->createResponse()
            ->withHeader('Content-Type', $originalFile->getMimeType())
            ->withHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->withHeader('Content-Length', (string)$originalFile->getSize())
            ->withBody($this->streamFactory->createStream($originalFile->getContents()));

        throw new PropagateResponseException($response);
    }

    protected function loadProjectsForPerson(Person $person): void
    {
        $projectUids = $this->projectPersonRepository->findProjectUidsByPerson((int)$person->getUid());
        $projects = new ObjectStorage();

        foreach ($projectUids as $projectUid) {
            $project = $this->projectRepository->findByUid((int)$projectUid);
            if ($project instanceof Project) {
                $projects->attach($project);
            }
        }

        $person->setProjects($projects);
    }

    /**
     * Resolve the detail page PID from settings or site configuration
     */
    protected function resolveDetailPid(string $entityType, array $settings = []): int
    {
        $settings = !empty($settings) ? $settings : $this->settings;

        // 1. FlexForm override
        if (!empty($settings['detailPid'])) {
            return (int)$settings['detailPid'];
        }

        // 2. Site Configuration / Settings fallback
        /** @var Site $site */
        $site = $this->request->getAttribute('site');
        
        $configSuffix = strtolower($entityType);
        $fieldName = 'academics_' . $configSuffix . '_detail_pid';
        $pidValue = null;

        // Check Site Configuration (config.yaml)
        $siteConfig = $site->getConfiguration();
        if (isset($siteConfig[$fieldName])) {
            $pidValue = $siteConfig[$fieldName];
        }

        // Check Site Settings (settings.yaml - TYPO3 v12+)
        if (!$pidValue && method_exists($site, 'getSettings')) {
            $siteSettings = $site->getSettings();
            if ($siteSettings->has($fieldName)) {
                $pidValue = $siteSettings->get($fieldName);
            }
        }

        if ($pidValue) {
            // Handle t3:// link syntax
            if (is_string($pidValue) && strpos($pidValue, 't3://page?uid=') === 0) {
                return (int)str_replace('t3://page?uid=', '', $pidValue);
            }
            return (int)$pidValue;
        }

        return 0;
    }
}
