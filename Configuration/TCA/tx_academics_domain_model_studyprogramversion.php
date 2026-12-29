<?php

/*
 * This file is part of the "Spark Academics" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) Ernedin Zajko <ezajko@root.ba>
 */

defined('TYPO3') or die();

return [
    'ctrl' => [
        'title' => 'Study Program Version',
        'label' => 'title',
        'label_alt' => 'academic_year',
        'label_alt_force' => true,
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'sortby' => 'sorting',
        'versioningWS' => true,
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'searchFields' => 'title,academic_year,decision_number,change_summary',
        'iconfile' => 'EXT:academics/Resources/Public/Icons/Extension.svg',
        'hideTable' => true,
    ],
    'types' => [
        '1' => [
            'showitem' => '
                --div--;General,
                    sys_language_uid, l10n_parent, l10n_diffsource, hidden, is_active,
                    title, academic_year, uuid, status, change_type, change_percentage,
                --div--;Decision,
                    decision_body, decision_number, decision_date, valid_from, valid_to,
                --div--;Content,
                    change_summary, document_links, curricula,
                --div--;Access,
                    starttime, endtime
            ',
        ],
    ],
    'columns' => [
        'sys_language_uid' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.language',
            'config' => [
                'type' => 'language',
            ],
        ],
        'l10n_parent' => [
            'displayCond' => 'FIELD:sys_language_uid:>:0',
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.l18n_parent',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['', 0],
                ],
                'foreign_table' => 'tx_academics_domain_model_studyprogramversion',
                'foreign_table_where' => 'AND {#tx_academics_domain_model_studyprogramversion}.{#pid}=###CURRENT_PID### AND {#tx_academics_domain_model_studyprogramversion}.{#sys_language_uid} IN (-1,0)',
                'default' => 0,
            ],
        ],
        'l10n_diffsource' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'hidden' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.visible',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    [
                        0 => '',
                        1 => '',
                        'invertStateDisplay' => true,
                    ],
                ],
            ],
        ],
        'starttime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.starttime',
            'config' => [
                'type' => 'input',
                'renderType' => 'inputDateTime',
                'eval' => 'datetime,int',
                'default' => 0,
                'behaviour' => [
                    'allowLanguageSynchronization' => true,
                ],
                'l10n_mode' => 'exclude',
            ],
        ],
        'endtime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.endtime',
            'config' => [
                'type' => 'input',
                'renderType' => 'inputDateTime',
                'eval' => 'datetime,int',
                'default' => 0,
                'range' => [
                    'upper' => 2147483647,
                ],
                'behaviour' => [
                    'allowLanguageSynchronization' => true,
                ],
                'l10n_mode' => 'exclude',
            ],
        ],
        'is_active' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Active Version',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
            ],
        ],
        'title' => [
            'exclude' => true,
            'label' => 'Version Label',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim,required',
            ],
        ],
        'academic_year' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Academic Year (e.g. 2024/2025)',
            'config' => [
                'type' => 'input',
                'size' => 20,
                'eval' => 'trim',
                'default' => '',
            ],
        ],
        'uuid' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'UUID',
            'config' => [
                'type' => 'uuid',
            ],
        ],
        'status' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Status',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['Draft', 'draft'],
                    ['Adopted', 'adopted'],
                    ['Active', 'active'],
                    ['Archived', 'archived'],
                ],
                'default' => 'draft',
            ],
        ],
        'change_type' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Change Type',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['New Study Program', 'new'],
                    ['Change / Amendment', 'modification'],
                    ['Regular Modernization', 'modernization'],
                    ['Other', 'other'],
                ],
                'default' => 'new',
            ],
        ],
        'change_percentage' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Change Percentage (%)',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0,
                'range' => [
                    'lower' => 0,
                    'upper' => 100,
                ],
            ],
        ],
        'decision_body' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Decision Body',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['-- Select --', ''],
                    ['Senate', 'senate'],
                    ['Faculty Council', 'faculty_council'],
                    ['Other', 'other'],
                ],
                'default' => '',
            ],
        ],
        'decision_number' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Decision Number',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
            ],
        ],
        'decision_date' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Decision Date',
            'config' => [
                'type' => 'datetime',
                'format' => 'date',
                'default' => 0,
            ],
        ],
        'valid_from' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Valid From',
            'config' => [
                'type' => 'datetime',
                'format' => 'date',
                'default' => 0,
            ],
        ],
        'valid_to' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Valid To',
            'config' => [
                'type' => 'datetime',
                'format' => 'date',
                'default' => 0,
            ],
        ],
        'change_summary' => [
            'exclude' => true,
            'label' => 'Change Summary',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'document_links' => [
            'exclude' => true,
            'label' => 'Document Links (decisions, regulations, reports)',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'curricula' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Curricula',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_academics_domain_model_curriculum',
                'foreign_table_where' => 'AND {#tx_academics_domain_model_curriculum}.{#sys_language_uid} IN (-1,0) ORDER BY title',
                'MM' => 'tx_academics_domain_model_studyprogramversion_curricula_mm',
                'size' => 5,
                'maxitems' => 99,
            ],
        ],
        'study_program' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
    ],
];
