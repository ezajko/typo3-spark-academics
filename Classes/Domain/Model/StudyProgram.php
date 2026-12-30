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

namespace RootBa\Academics\Domain\Model;

use TYPO3\CMS\Beuser\Domain\Model\BackendUser;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

/**
 * StudyProgram domain model
 * Represents an academic study program (Bachelor, Master, PhD, etc.)
 * 
 * @author Ernedin Zajko <ezajko@root.ba>
 */
class StudyProgram extends AbstractEntity
{
    protected string $title = '';
    protected string $acronym = '';
    protected string $slug = '';
    protected string $uuid = '';
    protected string $description = '';
    protected string $summary = '';
    protected string $landingPage = '';
    protected bool $isActive = false;
    protected string $programWebsite = '';
    protected string $startSemesters = '';
    protected string $admissionCategory = '';
    protected string $qualificationFrameworkLevel = '';
    protected string $programObjectives = '';
    protected string $learningOutcomes = '';
    protected string $admissionRequirements = '';
    protected string $selectionProcedure = '';
    protected string $qualificationFrameworkNote = '';
    protected string $professionalStatus = '';
    protected string $gradingScale = '';
    protected string $qualityAssurance = '';
    protected string $studyCompletionRules = '';
    protected string $nextSemesterRequirements = '';
    protected string $electiveRules = '';
    protected string $mobilityRules = '';
    protected string $practicalTeachingNote = '';
    protected string $applicationPeriods = '';
    protected string $feesText = '';
    protected string $accreditations = '';
    protected string $regulationLinks = '';
    protected ?Person $programCoordinator = null;

    /**
     * Organizations (unified, replaces deprecated departments/chairs)
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\Organization>
     */
    protected ?ObjectStorage $organizations = null;

    protected ?StudyCycle $studyCycle = null;
    protected ?ScientificField $scientificField = null;

    /**
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\StudyType>
     */
    protected ?ObjectStorage $studyTypes = null;

    /**
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\ModeOfStudy>
     */
    protected ?ObjectStorage $modesOfStudy = null;

    /**
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\Language>
     */
    protected ?ObjectStorage $languages = null;
    protected int $durationSemesters = 0;
    protected int $durationYears = 0;
    protected int $ectsCredits = 0;
    protected string $qualificationTitle = '';

    /**
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<BackendUser>
     */
    protected ?ObjectStorage $beUsers = null;

    /**
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\Person>
     */
    protected ?ObjectStorage $persons = null;

    /**
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\Curriculum>
     */
    protected ?ObjectStorage $curricula = null;

    /**
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\StudyProgramVersion>
     */
    protected ?ObjectStorage $versions = null;

    public function __construct()
    {
        $this->beUsers = new ObjectStorage();
        $this->persons = new ObjectStorage();
        $this->organizations = new ObjectStorage();
        $this->studyTypes = new ObjectStorage();
        $this->modesOfStudy = new ObjectStorage();
        $this->languages = new ObjectStorage();
        $this->curricula = new ObjectStorage();
        $this->versions = new ObjectStorage();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getAcronym(): string
    {
        return $this->acronym;
    }

    public function setAcronym(string $acronym): void
    {
        $this->acronym = $acronym;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): void
    {
        $this->slug = $slug;
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function setUuid(string $uuid): void
    {
        $this->uuid = $uuid;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getSummary(): string
    {
        return $this->summary;
    }

    public function setSummary(string $summary): void
    {
        $this->summary = $summary;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function getIsActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): void
    {
        $this->isActive = $isActive;
    }

    public function getProgramWebsite(): string
    {
        return $this->programWebsite;
    }

    public function setProgramWebsite(string $programWebsite): void
    {
        $this->programWebsite = $programWebsite;
    }

    public function getStartSemesters(): string
    {
        return $this->startSemesters;
    }

    public function setStartSemesters(string $startSemesters): void
    {
        $this->startSemesters = $startSemesters;
    }

    public function getAdmissionCategory(): string
    {
        return $this->admissionCategory;
    }

    public function setAdmissionCategory(string $admissionCategory): void
    {
        $this->admissionCategory = $admissionCategory;
    }

    public function getQualificationFrameworkLevel(): string
    {
        return $this->qualificationFrameworkLevel;
    }

    public function setQualificationFrameworkLevel(string $qualificationFrameworkLevel): void
    {
        $this->qualificationFrameworkLevel = $qualificationFrameworkLevel;
    }

    public function getProgramObjectives(): string
    {
        return $this->programObjectives;
    }

    public function setProgramObjectives(string $programObjectives): void
    {
        $this->programObjectives = $programObjectives;
    }

    public function getLearningOutcomes(): string
    {
        return $this->learningOutcomes;
    }

    public function setLearningOutcomes(string $learningOutcomes): void
    {
        $this->learningOutcomes = $learningOutcomes;
    }

    public function getAdmissionRequirements(): string
    {
        return $this->admissionRequirements;
    }

    public function setAdmissionRequirements(string $admissionRequirements): void
    {
        $this->admissionRequirements = $admissionRequirements;
    }

    public function getSelectionProcedure(): string
    {
        return $this->selectionProcedure;
    }

    public function setSelectionProcedure(string $selectionProcedure): void
    {
        $this->selectionProcedure = $selectionProcedure;
    }

    public function getQualificationFrameworkNote(): string
    {
        return $this->qualificationFrameworkNote;
    }

    public function setQualificationFrameworkNote(string $qualificationFrameworkNote): void
    {
        $this->qualificationFrameworkNote = $qualificationFrameworkNote;
    }

    public function getProfessionalStatus(): string
    {
        return $this->professionalStatus;
    }

    public function setProfessionalStatus(string $professionalStatus): void
    {
        $this->professionalStatus = $professionalStatus;
    }

    public function getGradingScale(): string
    {
        return $this->gradingScale;
    }

    public function setGradingScale(string $gradingScale): void
    {
        $this->gradingScale = $gradingScale;
    }

    public function getQualityAssurance(): string
    {
        return $this->qualityAssurance;
    }

    public function setQualityAssurance(string $qualityAssurance): void
    {
        $this->qualityAssurance = $qualityAssurance;
    }

    public function getStudyCompletionRules(): string
    {
        return $this->studyCompletionRules;
    }

    public function setStudyCompletionRules(string $studyCompletionRules): void
    {
        $this->studyCompletionRules = $studyCompletionRules;
    }

    public function getNextSemesterRequirements(): string
    {
        return $this->nextSemesterRequirements;
    }

    public function setNextSemesterRequirements(string $nextSemesterRequirements): void
    {
        $this->nextSemesterRequirements = $nextSemesterRequirements;
    }

    public function getElectiveRules(): string
    {
        return $this->electiveRules;
    }

    public function setElectiveRules(string $electiveRules): void
    {
        $this->electiveRules = $electiveRules;
    }

    public function getMobilityRules(): string
    {
        return $this->mobilityRules;
    }

    public function setMobilityRules(string $mobilityRules): void
    {
        $this->mobilityRules = $mobilityRules;
    }

    public function getPracticalTeachingNote(): string
    {
        return $this->practicalTeachingNote;
    }

    public function setPracticalTeachingNote(string $practicalTeachingNote): void
    {
        $this->practicalTeachingNote = $practicalTeachingNote;
    }

    public function getApplicationPeriods(): string
    {
        return $this->applicationPeriods;
    }

    public function setApplicationPeriods(string $applicationPeriods): void
    {
        $this->applicationPeriods = $applicationPeriods;
    }

    public function getFeesText(): string
    {
        return $this->feesText;
    }

    public function setFeesText(string $feesText): void
    {
        $this->feesText = $feesText;
    }

    public function getAccreditations(): string
    {
        return $this->accreditations;
    }

    public function setAccreditations(string $accreditations): void
    {
        $this->accreditations = $accreditations;
    }

    public function getRegulationLinks(): string
    {
        return $this->regulationLinks;
    }

    public function setRegulationLinks(string $regulationLinks): void
    {
        $this->regulationLinks = $regulationLinks;
    }

    public function getProgramCoordinator(): ?Person
    {
        return $this->programCoordinator;
    }

    public function setProgramCoordinator(?Person $programCoordinator): void
    {
        $this->programCoordinator = $programCoordinator;
    }

    /**
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<BackendUser>
     */
    public function getBeUsers(): ?ObjectStorage
    {
        return $this->beUsers;
    }

    /**
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<BackendUser> $beUsers
     */
    public function setBeUsers(ObjectStorage $beUsers): void
    {
        $this->beUsers = $beUsers;
    }

    /**
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\Person>
     */
    public function getPersons(): ?ObjectStorage
    {
        return $this->persons;
    }

    /**
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\Person> $persons
     */
    public function setPersons(ObjectStorage $persons): void
    {
        $this->persons = $persons;
    }

    public function getLandingPage(): string
    {
        return $this->landingPage;
    }

    public function setLandingPage(string $landingPage): void
    {
        $this->landingPage = $landingPage;
    }

    /**
     * Organizations (unified, replaces deprecated departments/chairs)
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\Organization>
     */
    public function getOrganizations(): ?ObjectStorage
    {
        return $this->organizations;
    }

    /**
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\Organization> $organizations
     */
    public function setOrganizations(ObjectStorage $organizations): void
    {
        $this->organizations = $organizations;
    }

    public function addOrganization(Organization $organization): void
    {
        $this->organizations->attach($organization);
    }

    public function removeOrganization(Organization $organization): void
    {
        $this->organizations->detach($organization);
    }

    public function getStudyCycle(): ?StudyCycle
    {
        return $this->studyCycle;
    }

    public function setStudyCycle(?StudyCycle $studyCycle): void
    {
        $this->studyCycle = $studyCycle;
    }

    public function getScientificField(): ?ScientificField
    {
        return $this->scientificField;
    }

    public function setScientificField(?ScientificField $scientificField): void
    {
        $this->scientificField = $scientificField;
    }

    /**
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\StudyType>
     */
    public function getStudyTypes(): ?ObjectStorage
    {
        return $this->studyTypes;
    }

    /**
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\StudyType> $studyTypes
     */
    public function setStudyTypes(ObjectStorage $studyTypes): void
    {
        $this->studyTypes = $studyTypes;
    }

    /**
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\ModeOfStudy>
     */
    public function getModesOfStudy(): ?ObjectStorage
    {
        return $this->modesOfStudy;
    }

    /**
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\ModeOfStudy> $modesOfStudy
     */
    public function setModesOfStudy(ObjectStorage $modesOfStudy): void
    {
        $this->modesOfStudy = $modesOfStudy;
    }

    /**
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\Language>
     */
    public function getLanguages(): ?ObjectStorage
    {
        return $this->languages;
    }

    /**
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\Language> $languages
     */
    public function setLanguages(ObjectStorage $languages): void
    {
        $this->languages = $languages;
    }

    public function getDurationSemesters(): int
    {
        return $this->durationSemesters;
    }

    public function setDurationSemesters(int $durationSemesters): void
    {
        $this->durationSemesters = $durationSemesters;
    }

    public function getDurationYears(): int
    {
        return $this->durationYears;
    }

    public function setDurationYears(int $durationYears): void
    {
        $this->durationYears = $durationYears;
    }

    public function getEctsCredits(): int
    {
        return $this->ectsCredits;
    }

    public function setEctsCredits(int $ectsCredits): void
    {
        $this->ectsCredits = $ectsCredits;
    }

    public function getQualificationTitle(): string
    {
        return $this->qualificationTitle;
    }

    public function setQualificationTitle(string $qualificationTitle): void
    {
        $this->qualificationTitle = $qualificationTitle;
    }

    /**
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\Curriculum>
     */
    public function getCurricula(): ?ObjectStorage
    {
        return $this->curricula;
    }

    /**
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\Curriculum> $curricula
     */
    public function setCurricula(ObjectStorage $curricula): void
    {
        $this->curricula = $curricula;
    }

    /**
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\StudyProgramVersion>
     */
    public function getVersions(): ?ObjectStorage
    {
        return $this->versions;
    }

    /**
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\StudyProgramVersion> $versions
     */
    public function setVersions(ObjectStorage $versions): void
    {
        $this->versions = $versions;
    }

    public function addVersion(StudyProgramVersion $version): void
    {
        $this->versions->attach($version);
    }

    public function removeVersion(StudyProgramVersion $version): void
    {
        $this->versions->detach($version);
    }

    /**
     * Returns the currently active version, if any.
     */
    public function getActiveVersion(): ?StudyProgramVersion
    {
        if (!$this->versions) {
            return null;
        }
        $active = null;
        foreach ($this->versions as $version) {
            if ($version->isActive()) {
                if ($active === null || $version->getAcademicYear() > $active->getAcademicYear()) {
                    $active = $version;
                }
            }
        }
        return $active;
    }
}
