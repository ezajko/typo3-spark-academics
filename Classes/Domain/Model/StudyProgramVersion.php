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

use DateTime;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

/**
 * Version of an academic study program.
 *
 * Tracks adopted versions, academic years, formal decisions and the linked curricula.
 */
class StudyProgramVersion extends AbstractEntity
{
    protected string $title = '';
    protected string $academicYear = '';
    protected string $uuid = '';
    protected bool $isActive = false;
    protected string $status = 'draft';
    protected string $changeType = '';
    protected int $changePercentage = 0;
    protected string $decisionBody = '';
    protected string $decisionNumber = '';
    protected ?DateTime $decisionDate = null;
    protected ?DateTime $validFrom = null;
    protected ?DateTime $validTo = null;
    protected string $changeSummary = '';
    protected string $documentLinks = '';

    /**
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\RootBa\Academics\Domain\Model\Curriculum>
     */
    protected ?ObjectStorage $curricula = null;

    public function __construct()
    {
        $this->curricula = new ObjectStorage();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getAcademicYear(): string
    {
        return $this->academicYear;
    }

    public function setAcademicYear(string $academicYear): void
    {
        $this->academicYear = $academicYear;
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function setUuid(string $uuid): void
    {
        $this->uuid = $uuid;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): void
    {
        $this->isActive = $isActive;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getChangeType(): string
    {
        return $this->changeType;
    }

    public function setChangeType(string $changeType): void
    {
        $this->changeType = $changeType;
    }

    public function getChangePercentage(): int
    {
        return $this->changePercentage;
    }

    public function setChangePercentage(int $changePercentage): void
    {
        $this->changePercentage = $changePercentage;
    }

    public function getDecisionBody(): string
    {
        return $this->decisionBody;
    }

    public function setDecisionBody(string $decisionBody): void
    {
        $this->decisionBody = $decisionBody;
    }

    public function getDecisionNumber(): string
    {
        return $this->decisionNumber;
    }

    public function setDecisionNumber(string $decisionNumber): void
    {
        $this->decisionNumber = $decisionNumber;
    }

    public function getDecisionDate(): ?DateTime
    {
        return $this->decisionDate;
    }

    public function setDecisionDate(?DateTime $decisionDate): void
    {
        $this->decisionDate = $decisionDate;
    }

    public function getValidFrom(): ?DateTime
    {
        return $this->validFrom;
    }

    public function setValidFrom(?DateTime $validFrom): void
    {
        $this->validFrom = $validFrom;
    }

    public function getValidTo(): ?DateTime
    {
        return $this->validTo;
    }

    public function setValidTo(?DateTime $validTo): void
    {
        $this->validTo = $validTo;
    }

    public function getChangeSummary(): string
    {
        return $this->changeSummary;
    }

    public function setChangeSummary(string $changeSummary): void
    {
        $this->changeSummary = $changeSummary;
    }

    public function getDocumentLinks(): string
    {
        return $this->documentLinks;
    }

    public function setDocumentLinks(string $documentLinks): void
    {
        $this->documentLinks = $documentLinks;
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

    public function addCurriculum(Curriculum $curriculum): void
    {
        $this->curricula->attach($curriculum);
    }

    public function removeCurriculum(Curriculum $curriculum): void
    {
        $this->curricula->detach($curriculum);
    }
}
