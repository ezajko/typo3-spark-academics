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
        'title' => 'Study Program',
        'label' => 'title',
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
        'searchFields' => 'title,acronym,uuid',
        'iconfile' => 'EXT:academics/Resources/Public/Icons/Extension.svg',
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
    ],
    'types' => [
        '1' => [
            'showitem' => '
                --div--;General,
                    hidden, landing_page, is_active, title, acronym, slug, uuid, summary, description, program_website,
                --div--;Organization,
                    organizations, study_cycle, scientific_field, study_types, modes_of_study, languages,
                --div--;Details,
                    qualification_title, qualification_framework_level, duration_years, duration_semesters, ects_credits,
                --div--;Admission,
                    admission_requirements, selection_procedure, application_periods, start_semesters, admission_category,
                --div--;Content,
                    program_objectives, learning_outcomes, qualification_framework_note, professional_status,
                    grading_scale, accreditations, regulation_links,
                --div--;Quality Assurance,
                    quality_assurance, study_completion_rules, next_semester_requirements,
                    elective_rules, mobility_rules, practical_teaching_note,
                --div--;Curriculum,
                    curricula, versions,
                --div--;Editors,
                    be_users,
                --div--;People,
                    persons, program_coordinator,
                --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.access,
                    starttime, endtime
            '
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
                'foreign_table' => 'tx_academics_domain_model_studyprogram',
                'foreign_table_where' => 'AND {#tx_academics_domain_model_studyprogram}.{#pid}=###CURRENT_PID### AND {#tx_academics_domain_model_studyprogram}.{#sys_language_uid} IN (-1,0)',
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
                        'invertStateDisplay' => true
                    ]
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
                    'allowLanguageSynchronization' => true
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
                    'allowLanguageSynchronization' => true
                ],
                'l10n_mode' => 'exclude',
            ],
        ],
        'landing_page' => [
            'exclude' => true,
            'label' => 'Landing Page',
            'description' => 'Internal TYPO3 page for this record',
            'config' => [
                'type' => 'link',
                'allowedTypes' => ['page'],
                'appearance' => [
                    'browserTitle' => 'Select Landing Page',
                ],
            ],
        ],
        'title' => [
            'exclude' => true,
            'label' => 'Title',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim,required'
            ],
        ],
        'slug' => [
            'exclude' => true,
            'label' => 'URL Slug',
            'config' => [
                'type' => 'slug',
                'generatorOptions' => [
                    'fields' => ['title'],
                    'replacements' => [
                        '/' => '-',
                    ],
                ],
                'fallbackCharacter' => '-',
                'eval' => 'unique',
                'default' => '',
            ],
        ],
        'acronym' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Acronym',
            'config' => [
                'type' => 'input',
                'size' => 10,
                'eval' => 'trim'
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
        'organizations' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Organizations',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_academics_domain_model_organization',
                'foreign_table_where' => 'AND {#tx_academics_domain_model_organization}.{#sys_language_uid} IN (-1,0) ORDER BY title',
                'MM' => 'tx_academics_domain_model_studyprogram_department_mm',
                'size' => 5,
                'maxitems' => 99,
                'default' => 0,
            ],
        ],
        'study_cycle' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Study Cycle',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'tx_academics_domain_model_studycycle',
                'items' => [['label' => '-- Select --', 'value' => 0]],
                'default' => 0,
            ],
        ],
        'scientific_field' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Scientific Field (Primary)',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectTree',
                'foreign_table' => 'tx_academics_domain_model_scientificfield',
                'foreign_table_where' => 'ORDER BY tx_academics_domain_model_scientificfield.sorting',
                'treeConfig' => [
                    'parentField' => 'parent',
                    'appearance' => [
                        'expandAll' => true,
                        'showHeader' => true,
                    ],
                ],
                'default' => 0,
                'minitems' => 0,
                'maxitems' => 1,
            ],
        ],
        'study_types' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Study Types',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_academics_domain_model_studytype',
                'MM' => 'tx_academics_domain_model_studyprogram_studytype_mm',
                'size' => 5,
                'maxitems' => 99,
                'default' => 0,
            ],
        ],
        'modes_of_study' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Modes of Study',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_academics_domain_model_modeofstudy',
                'MM' => 'tx_academics_domain_model_studyprogram_modeofstudy_mm',
                'size' => 5,
                'maxitems' => 99,
                'default' => 0,
            ],
        ],
        'languages' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Languages',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_academics_domain_model_language',
                'MM' => 'tx_academics_domain_model_studyprogram_language_mm',
                'size' => 5,
                'maxitems' => 99,
                'default' => 0,
                'fieldControl' => [
                    'editPopup' => [
                        'disabled' => false,
                    ],
                    'addRecord' => [
                        'disabled' => false,
                    ],
                    'listModule' => [
                        'disabled' => true,
                    ],
                ],
            ],
        ],
        'curricula' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Curricula',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_academics_domain_model_curriculum',
                'foreign_field' => 'study_program',
                'appearance' => [
                    'collapseAll' => true,
                    'expandSingle' => true,
                    'levelLinksPosition' => 'top',
                    'showSynchronizationLink' => true,
                    'showPossibleLocalizationRecords' => true,
                    'showAllLocalizationLink' => true,
                    'enabledControls' => [
                        'info' => false,
                    ],
                ]
            ],
        ],
        'duration_years' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Duration (Years)',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'duration_semesters' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Duration (Semesters)',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'ects_credits' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'ECTS Credits',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'qualification_title' => [
            'exclude' => true,
            'label' => 'Qualification Title',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'eval' => 'trim'
            ]
        ],
        'description' => [
            'exclude' => true,
            'label' => 'Description',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 15,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'summary' => [
            'exclude' => true,
            'label' => 'Summary',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 3,
                'eval' => 'trim',
            ],
        ],
        'is_active' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Active Study Program',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
            ],
        ],
        'program_website' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Program Website',
            'config' => [
                'type' => 'link',
                'allowedTypes' => ['page', 'url', 'file', 'email', 'folder'],
            ],
        ],
        'start_semesters' => [
            'exclude' => true,
            'label' => 'Start Semesters (e.g. Winter / Summer)',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
            ],
        ],
        'admission_category' => [
            'exclude' => true,
            'label' => 'Admission Category',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
            ],
        ],
        'qualification_framework_level' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Qualification Framework Level (e.g. BiH QF / EQF)',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
            ],
        ],
        'program_objectives' => [
            'exclude' => true,
            'label' => 'Program Objectives',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'learning_outcomes' => [
            'exclude' => true,
            'label' => 'Learning Outcomes',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'admission_requirements' => [
            'exclude' => true,
            'label' => 'Admission Requirements',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'selection_procedure' => [
            'exclude' => true,
            'label' => 'Selection Procedure',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'qualification_framework_note' => [
            'exclude' => true,
            'label' => 'Qualification Framework Note',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'professional_status' => [
            'exclude' => true,
            'label' => 'Professional Status / Career Opportunities',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'grading_scale' => [
            'exclude' => true,
            'label' => 'Grading Scale',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'quality_assurance' => [
            'exclude' => true,
            'label' => 'Quality Assurance',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'study_completion_rules' => [
            'exclude' => true,
            'label' => 'Study Completion Rules',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'next_semester_requirements' => [
            'exclude' => true,
            'label' => 'Requirements for Enrollment in Next Semester',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'elective_rules' => [
            'exclude' => true,
            'label' => 'Elective / Course Selection Rules',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'mobility_rules' => [
            'exclude' => true,
            'label' => 'Mobility / Exchange Rules',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'practical_teaching_note' => [
            'exclude' => true,
            'label' => 'Practical Teaching (30 ECTS) Note',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'application_periods' => [
            'exclude' => true,
            'label' => 'Application Periods / Deadlines',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'fees_text' => [
            'exclude' => true,
            'label' => 'Fees / Costs',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'accreditations' => [
            'exclude' => true,
            'label' => 'Accreditations',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 4,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'regulation_links' => [
            'exclude' => true,
            'label' => 'Regulation Links (exam regulations, decisions, documents)',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 6,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
        ],
        'versions' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Versions',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_academics_domain_model_studyprogramversion',
                'foreign_field' => 'study_program',
                'foreign_sortby' => 'sorting',
                'appearance' => [
                    'collapseAll' => true,
                    'expandSingle' => true,
                    'levelLinksPosition' => 'top',
                    'showSynchronizationLink' => true,
                    'showPossibleLocalizationRecords' => true,
                    'showAllLocalizationLink' => true,
                    'useSortable' => true,
                    'enabledControls' => [
                        'info' => false,
                    ],
                ],
            ],
        ],
        'program_coordinator' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Program Coordinator / Advisor',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'tx_academics_domain_model_person',
                'items' => [['label' => '-- Select --', 'value' => 0]],
                'default' => 0,
                'maxitems' => 1,
            ],
        ],
        'be_users' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Editors',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'be_users',
                'MM' => 'tx_academics_domain_model_studyprogram_beuser_mm',
                'size' => 5,
                'maxitems' => 99,
            ],
        ],
        'persons' => [
            'exclude' => true,
            'l10n_mode' => 'exclude',
            'label' => 'Members',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_academics_domain_model_person',
                'MM' => 'tx_academics_domain_model_person_studyprogram_mm',
                'size' => 10,
                'maxitems' => 9999,
            ],
        ],
    ],
];
