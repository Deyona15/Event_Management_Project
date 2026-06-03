@extends('layouts.admin')

@section('admin_content')
<div class="container-fluid">
    <div class="mb-4 pb-3 border-bottom">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">System Settings</h1>
        <p class="text-muted">Configure your Event Management Platform's core rules and identity.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-0 pt-4">
            <ul class="nav nav-tabs card-header-tabs" id="settingTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active font-weight-bold" id="general-tab" data-toggle="tab" href="#general" role="tab">
                        <i class="fas fa-cog mr-1"></i> General
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold" id="financial-tab" data-toggle="tab" href="#financial" role="tab">
                        <i class="fas fa-wallet mr-1"></i> Financial & Fees
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link font-weight-bold" id="security-tab" data-toggle="tab" href="#security" role="tab">
                        <i class="fas fa-shield-alt mr-1"></i> Security
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="card-body p-4">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="tab-content" id="settingTabsContent">
                    
                    <div class="tab-pane fade show active" id="general" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Site Name</label>
                                <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? 'Elite EventMS' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Support Email</label>
                                <input type="email" name="contact_email" class="form-control" value="{{ $settings['contact_email'] ?? 'support@eventms.com' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Currency Symbol</label>
                                <input type="text" name="currency" class="form-control" value="{{ $settings['currency'] ?? '₹' }}">
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="font-weight-bold">Site Logo</label>
                                <input type="file" name="site_logo" class="form-control-file">
                                @if(isset($settings['site_logo']))
                                    <img src="{{ asset('storage/' . $settings['site_logo']) }}?v={{ time() }}" width="100" class="mt-2 img-thumbnail shadow-sm">
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="financial" role="tabpanel">
                        <div class="alert alert-info border-0">
                            <small><i class="fas fa-info-circle"></i> These values are used to calculate total booking amounts in the Client module.</small>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Service Commission (%)</label>
                                <div class="input-group">
                                    <input type="number" name="service_commission" class="form-control" value="{{ $settings['service_commission'] ?? 10 }}">
                                    <div class="input-group-append"><span class="input-group-text">%</span></div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Tax/GST Percentage (%)</label>
                                <div class="input-group">
                                    <input type="number" name="tax_percentage" class="form-control" value="{{ $settings['tax_percentage'] ?? 5 }}">
                                    <div class="input-group-append"><span class="input-group-text">%</span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="security" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <h6 class="text-primary font-weight-bold mb-3">
                                    <i class="fas fa-key mr-2"></i> Password Policy & Account Safety
                                </h6>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold small">Minimum Password Length</label>
                                        <select name="min_password_length" class="form-control">
                                            <option value="6" {{ ($settings['min_password_length'] ?? '') == '6' ? 'selected' : '' }}>6 Characters</option>
                                            <option value="8" {{ ($settings['min_password_length'] ?? '') == '8' ? 'selected' : '' }}>8 Characters</option>
                                            <option value="12" {{ ($settings['min_password_length'] ?? '') == '12' ? 'selected' : '' }}>12 Characters</option>
                                            <option value="16" {{ ($settings['min_password_length'] ?? '') == '16' ? 'selected' : '' }}>16 Characters</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="custom-control custom-switch mb-3">
                                    <input type="checkbox" class="custom-control-input" id="specialChars" name="require_special_chars" 
                                        @checked(isset($settings['require_special_chars']) && $settings['require_special_chars'] == 'on')>
                                    <label class="custom-control-label font-weight-bold" for="specialChars">Require Special Characters</label>
                                    <p class="text-muted small">Forces symbols, numbers, and mixed case in passwords.</p>
                                </div>

                                <div class="custom-control custom-switch mb-4">
                                    <input type="checkbox" class="custom-control-input" id="passExpiry" name="password_expiry" 
                                        @checked(isset($settings['password_expiry']) && $settings['password_expiry'] == 'on')>
                                    <label class="custom-control-label font-weight-bold" for="passExpiry">Enable Password Expiry (90 Days)</label>
                                    <p class="text-muted small">Users will be asked to update their password every 3 months.</p>
                                </div>
                                
                                <hr>

                                <div class="custom-control custom-switch mb-2">
                                    <input type="checkbox" class="custom-control-input" id="maintenanceMode" name="maintenance_mode" 
                                        @checked(isset($settings['maintenance_mode']) && $settings['maintenance_mode'] == 'on')>
                                    <label class="custom-control-label font-weight-bold" for="maintenanceMode">Enable Maintenance Mode</label>
                                </div>
                                <p class="text-muted small">When enabled, only Admins can access the platform.</p>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="mt-4 pt-3 border-top text-right">
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">
                        <i class="fas fa-save mr-1"></i> Save All Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .nav-tabs .nav-link { border: none; color: #6c757d; padding: 1rem 1.5rem; }
    .nav-tabs .nav-link.active { color: #4e73df; border-bottom: 3px solid #4e73df; background: transparent; }
    .form-control:focus { border-color: #4e73df; box-shadow: none; }
</style>
@endsection