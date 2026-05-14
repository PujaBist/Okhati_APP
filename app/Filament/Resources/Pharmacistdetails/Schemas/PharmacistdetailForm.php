<?php

namespace App\Filament\Resources\Pharmacistdetails\Schemas;


use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class PharmacistdetailForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Tabs::make('Pharmacist Form')
                ->tabs([

                    // =========================
                    // IDENTITY
                    // =========================
                    Tabs\Tab::make('Identity')
                        ->schema([
                            TextInput::make('full_name')->required(),
                            TextInput::make('citizenship_number')->required(),
                            DatePicker::make('date_of_birth')->required(),
                            Select::make('gender')->options([
                                'male' => 'Male',
                                'female' => 'Female',
                                'other' => 'Other',
                            ])->required(),
                        ]),

                    // =========================
                    // EDUCATION
                    // =========================
                    Tabs\Tab::make('Education')
                        ->schema([
                            TextInput::make('qualification'),
                            TextInput::make('institution_name'),
                            TextInput::make('graduation_year')->numeric(),
                        ]),

                    // =========================
                    // NPC LICENSE
                    // =========================
                    Tabs\Tab::make('License')
                        ->schema([
                            TextInput::make('npc_registration_number'),

                            Select::make('license_status')->options([
                                'active' => 'Active',
                                'expired' => 'Expired',
                                'suspended' => 'Suspended',
                            ]),

                            DatePicker::make('license_issue_date'),
                            DatePicker::make('license_expiry_date'),
                        ]),

                    // =========================
                    // PHARMACY
                    // =========================
                    Tabs\Tab::make('Pharmacy')
                        ->schema([
                            TextInput::make('pharmacy_name'),
                            TextInput::make('pharmacy_license_number'),
                            TextInput::make('work_location_address'),
                        ]),

                    // =========================
                    // LEGAL
                    // =========================
                    Tabs\Tab::make('Legal')
                        ->schema([
                            Select::make('criminal_record_status')->options([
                                'clean' => 'Clean',
                                'pending' => 'Pending',
                                'recorded' => 'Recorded',
                            ]),

                            Select::make('drug_violation_status')->options([
                                'none' => 'None',
                                'warning' => 'Warning',
                                'serious' => 'Serious',
                            ]),
                        ]),

                    // =========================
                    // REVIEW
                    // =========================
                    Tabs\Tab::make('Review')
                        ->schema([
                            TextInput::make('dda_application_id'),

                            Select::make('inspection_status')->options([
                                'pending' => 'Pending',
                                'passed' => 'Passed',
                                'failed' => 'Failed',
                            ]),

                            Select::make('approval_status')->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                            ]),

                            DatePicker::make('approval_date'),

                            Select::make('status')->default('pending')->options([
                                'pending' => 'Pending',
                                'active' => 'Active',
                                'blocked' => 'Blocked',
                            ]),
                        ]),
                ]),
        ]);
    }
}