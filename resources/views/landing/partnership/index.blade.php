<x-landing-layout>

    <div class="hero-wrap2" style="background-image: url('front-end/images/hero_bg.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-7 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
             <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="{{ route('home') }}">Home</a></span> <span>Get Involved</span></p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Partner With Us</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section-3">
    	<div class="overlay"></div>
    	<div class="container">
    		<div class="row d-md-flex justify-content-center">
    			<div class="col-md-12 volunteer ftco-animate">
    				<h3 class="mb-4">Partner With Us</h3>
    				<p class="mb-4" style="color: rgba(255,255,255,.9);">Join us in empowering Tanzanian youth through STEM education. Fill out the form below to start a partnership that will transform lives and build a brighter future.</p>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Please fix the highlighted fields below.</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

    				<form action="{{ route('partnership.store') }}" method="POST" class="volunter-form" enctype="multipart/form-data">
                        @csrf
    					<!-- Personal Information Section -->
    					<h4 class="mt-5 mb-3" style="color: rgba(255,255,255,.9); border-bottom: 2px solid rgba(255,255,255,.3); padding-bottom: 10px;">Personal Information</h4>
    					
    					<div class="row">
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Full Name *</label>
    								<input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" placeholder="Your Full Name" value="{{ old('full_name') }}" required>
                                    @error('full_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Email Address *</label>
    								<input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="your.email@example.com" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    					</div>
    					
    					<div class="row">
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Phone Number *</label>
    								<input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="+255 XXX XXX XXX" value="{{ old('phone') }}" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Alternate Phone</label>
    								<input type="tel" name="alternate_phone" class="form-control @error('alternate_phone') is-invalid @enderror" placeholder="Optional alternate contact" value="{{ old('alternate_phone') }}">
                                    @error('alternate_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    					</div>
    					
    					<!-- Organization Information Section -->
    					<h4 class="mt-5 mb-3" style="color: rgba(255,255,255,.9); border-bottom: 2px solid rgba(255,255,255,.3); padding-bottom: 10px;">Organization Information</h4>
    					
    					<div class="row">
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Organization/Company Name *</label>
    								<input type="text" name="organization_name" class="form-control @error('organization_name') is-invalid @enderror" placeholder="Your Organization Name" value="{{ old('organization_name') }}" required>
                                    @error('organization_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Your Position/Title *</label>
    								<input type="text" name="position_title" class="form-control @error('position_title') is-invalid @enderror" placeholder="e.g., CEO, Director, Manager" value="{{ old('position_title') }}" required>
                                    @error('position_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    					</div>
    					
    					<div class="row">
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Organization Type *</label>
    								<select name="organization_type" class="form-control @error('organization_type') is-invalid @enderror" required style="background: transparent; color: rgba(255,255,255,.8); border: 2px solid rgba(255,255,255,.7);">
    									<option value="">Select Organization Type</option>
    									<option value="NGO" {{ old('organization_type') === 'NGO' ? 'selected' : '' }}>Non-Governmental Organization (NGO)</option>
    									<option value="Corporate" {{ old('organization_type') === 'Corporate' ? 'selected' : '' }}>Corporate/Private Company</option>
    									<option value="Foundation" {{ old('organization_type') === 'Foundation' ? 'selected' : '' }}>Foundation</option>
    									<option value="Government" {{ old('organization_type') === 'Government' ? 'selected' : '' }}>Government Agency</option>
    									<option value="Educational" {{ old('organization_type') === 'Educational' ? 'selected' : '' }}>Educational Institution</option>
    									<option value="Individual" {{ old('organization_type') === 'Individual' ? 'selected' : '' }}>Individual/Individual Donor</option>
    									<option value="Other" {{ old('organization_type') === 'Other' ? 'selected' : '' }}>Other</option>
    								</select>
                                    @error('organization_type')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Organization Website</label>
    								<input type="url" name="organization_website" class="form-control @error('organization_website') is-invalid @enderror" placeholder="https://www.example.com" value="{{ old('organization_website') }}">
                                    @error('organization_website')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    					</div>
    					
    					<!-- Address Information -->
    					<h4 class="mt-5 mb-3" style="color: rgba(255,255,255,.9); border-bottom: 2px solid rgba(255,255,255,.3); padding-bottom: 10px;">Address Information</h4>
    					
    					<div class="form-group">
    						<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Street Address *</label>
    						<input type="text" name="street_address" class="form-control @error('street_address') is-invalid @enderror" placeholder="Street Address, Building Number" value="{{ old('street_address') }}" required>
                            @error('street_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
    					</div>
    					
    					<div class="row">
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">City *</label>
    								<input type="text" name="city" class="form-control @error('city') is-invalid @enderror" placeholder="City" value="{{ old('city') }}" required>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Region/State *</label>
    								<input type="text" name="region_state" class="form-control @error('region_state') is-invalid @enderror" placeholder="Region or State" value="{{ old('region_state') }}" required>
                                    @error('region_state')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    					</div>
    					
    					<div class="row">
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Postal/ZIP Code</label>
    								<input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror" placeholder="Postal Code" value="{{ old('postal_code') }}">
                                    @error('postal_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Country *</label>
    								<input type="text" name="country" class="form-control @error('country') is-invalid @enderror" placeholder="Country" value="{{ old('country') }}" required>
                                    @error('country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    					</div>
    					
    					<!-- Partnership Details Section -->
    					<h4 class="mt-5 mb-3" style="color: rgba(255,255,255,.9); border-bottom: 2px solid rgba(255,255,255,.3); padding-bottom: 10px;">Partnership Details</h4>
    					
    					<div class="form-group">
    						<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Area of Partnership *</label>
    						<select name="partnership_area" class="form-control @error('partnership_area') is-invalid @enderror" required style="background: transparent; color: rgba(255,255,255,.8); border: 2px solid rgba(255,255,255,.7);">
    							<option value="">Select Area of Partnership</option>
    							<option value="Funding" {{ old('partnership_area') === 'Funding' ? 'selected' : '' }}>Funding/Financial Support</option>
    							<option value="Equipment" {{ old('partnership_area') === 'Equipment' ? 'selected' : '' }}>Equipment/Resource Donation</option>
    							<option value="Volunteering" {{ old('partnership_area') === 'Volunteering' ? 'selected' : '' }}>Volunteer Services</option>
    							<option value="Technical" {{ old('partnership_area') === 'Technical' ? 'selected' : '' }}>Technical Expertise/Training</option>
    							<option value="Infrastructure" {{ old('partnership_area') === 'Infrastructure' ? 'selected' : '' }}>Infrastructure/Facilities</option>
    							<option value="Scholarship" {{ old('partnership_area') === 'Scholarship' ? 'selected' : '' }}>Scholarship/Sponsorship Program</option>
    							<option value="Research" {{ old('partnership_area') === 'Research' ? 'selected' : '' }}>Research Collaboration</option>
    							<option value="Awareness" {{ old('partnership_area') === 'Awareness' ? 'selected' : '' }}>Awareness/Marketing Support</option>
    							<option value="Corporate" {{ old('partnership_area') === 'Corporate' ? 'selected' : '' }}>Corporate Social Responsibility (CSR)</option>
    							<option value="Multi" {{ old('partnership_area') === 'Multi' ? 'selected' : '' }}>Multiple Areas (Please specify in message)</option>
    							<option value="Other" {{ old('partnership_area') === 'Other' ? 'selected' : '' }}>Other (Please specify in message)</option>
    						</select>
                            @error('partnership_area')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
    					</div>
    					
    					<div class="row">
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Preferred Partnership Duration *</label>
    								<select name="partnership_duration" class="form-control @error('partnership_duration') is-invalid @enderror" required style="background: transparent; color: rgba(255,255,255,.8); border: 2px solid rgba(255,255,255,.7);">
    									<option value="">Select Duration</option>
    									<option value="One-time" {{ old('partnership_duration') === 'One-time' ? 'selected' : '' }}>One-time Support</option>
    									<option value="6months" {{ old('partnership_duration') === '6months' ? 'selected' : '' }}>6 Months</option>
    									<option value="1year" {{ old('partnership_duration') === '1year' ? 'selected' : '' }}>1 Year</option>
    									<option value="2years" {{ old('partnership_duration') === '2years' ? 'selected' : '' }}>2 Years</option>
    									<option value="3years" {{ old('partnership_duration') === '3years' ? 'selected' : '' }}>3 Years</option>
    									<option value="5years" {{ old('partnership_duration') === '5years' ? 'selected' : '' }}>5+ Years</option>
    									<option value="Ongoing" {{ old('partnership_duration') === 'Ongoing' ? 'selected' : '' }}>Ongoing/Long-term</option>
    								</select>
                                    @error('partnership_duration')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    						<div class="col-md-6">
    							<div class="form-group">
    								<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Estimated Budget/Value (Optional)</label>
    								<input type="text" name="estimated_budget_value" class="form-control @error('estimated_budget_value') is-invalid @enderror" placeholder="e.g., $10,000 or TZS 25,000,000" value="{{ old('estimated_budget_value') }}">
                                    @error('estimated_budget_value')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
    							</div>
    						</div>
    					</div>
    					
    					<div class="form-group">
    						<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Target Geographic Area</label>
    						<select name="target_geographic_area" class="form-control @error('target_geographic_area') is-invalid @enderror" style="background: transparent; color: rgba(255,255,255,.8); border: 2px solid rgba(255,255,255,.7);">
    							<option value="">Select Target Area (Optional)</option>
    							<option value="Nationwide" {{ old('target_geographic_area') === 'Nationwide' ? 'selected' : '' }}>Nationwide (All Tanzania)</option>
    							<option value="Dar es Salaam" {{ old('target_geographic_area') === 'Dar es Salaam' ? 'selected' : '' }}>Dar es Salaam</option>
    							<option value="Arusha" {{ old('target_geographic_area') === 'Arusha' ? 'selected' : '' }}>Arusha</option>
    							<option value="Mwanza" {{ old('target_geographic_area') === 'Mwanza' ? 'selected' : '' }}>Mwanza</option>
    							<option value="Dodoma" {{ old('target_geographic_area') === 'Dodoma' ? 'selected' : '' }}>Dodoma</option>
    							<option value="Kilimanjaro" {{ old('target_geographic_area') === 'Kilimanjaro' ? 'selected' : '' }}>Kilimanjaro</option>
    							<option value="Tanga" {{ old('target_geographic_area') === 'Tanga' ? 'selected' : '' }}>Tanga</option>
    							<option value="Morogoro" {{ old('target_geographic_area') === 'Morogoro' ? 'selected' : '' }}>Morogoro</option>
    							<option value="Mbeya" {{ old('target_geographic_area') === 'Mbeya' ? 'selected' : '' }}>Mbeya</option>
    							<option value="Rural" {{ old('target_geographic_area') === 'Rural' ? 'selected' : '' }}>Rural Areas</option>
    							<option value="Urban" {{ old('target_geographic_area') === 'Urban' ? 'selected' : '' }}>Urban Areas</option>
    							<option value="Specific" {{ old('target_geographic_area') === 'Specific' ? 'selected' : '' }}>Specific Region/Location</option>
    						</select>
                            @error('target_geographic_area')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
    					</div>
    					
    				
    					<!-- Additional Information Section -->
    					<h4 class="mt-5 mb-3" style="color: rgba(255,255,255,.9); border-bottom: 2px solid rgba(255,255,255,.3); padding-bottom: 10px;">Additional Information</h4>
    					
    					<div class="form-group">
    						<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">How did you hear about us? *</label>
    						<select name="heard_about_us" class="form-control @error('heard_about_us') is-invalid @enderror" required style="background: transparent; color: rgba(255,255,255,.8); border: 2px solid rgba(255,255,255,.7);">
    							<option value="">Select an option</option>
    							<option value="Website" {{ old('heard_about_us') === 'Website' ? 'selected' : '' }}>Website</option>
    							<option value="Social Media" {{ old('heard_about_us') === 'Social Media' ? 'selected' : '' }}>Social Media</option>
    							<option value="Referral" {{ old('heard_about_us') === 'Referral' ? 'selected' : '' }}>Referral/Recommendation</option>
    							<option value="Event" {{ old('heard_about_us') === 'Event' ? 'selected' : '' }}>Event/Conference</option>
    							<option value="News" {{ old('heard_about_us') === 'News' ? 'selected' : '' }}>News/Media</option>
    							<option value="Search" {{ old('heard_about_us') === 'Search' ? 'selected' : '' }}>Search Engine</option>
    							<option value="Other" {{ old('heard_about_us') === 'Other' ? 'selected' : '' }}>Other</option>
    						</select>
                            @error('heard_about_us')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
    					</div>
    					
    					<div class="form-group">
    						<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Preferred Contact Method *</label>
    						<select name="preferred_contact_method" class="form-control @error('preferred_contact_method') is-invalid @enderror" required style="background: transparent; color: rgba(255,255,255,.8); border: 2px solid rgba(255,255,255,.7);">
    							<option value="">Select Preferred Method</option>
    							<option value="Email" {{ old('preferred_contact_method') === 'Email' ? 'selected' : '' }}>Email</option>
    							<option value="Phone" {{ old('preferred_contact_method') === 'Phone' ? 'selected' : '' }}>Phone Call</option>
    							<option value="WhatsApp" {{ old('preferred_contact_method') === 'WhatsApp' ? 'selected' : '' }}>WhatsApp</option>
    							<option value="Meeting" {{ old('preferred_contact_method') === 'Meeting' ? 'selected' : '' }}>In-person Meeting</option>
    							<option value="Video" {{ old('preferred_contact_method') === 'Video' ? 'selected' : '' }}>Virtual Meeting</option>
    						</select>
                            @error('preferred_contact_method')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
    					</div>
    					
    					<div class="form-group">
    						<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Partnership Proposal/Message *</label>
    						<textarea name="proposal_message" cols="30" rows="8" class="form-control @error('proposal_message') is-invalid @enderror" placeholder="Please provide details about your partnership proposal, goals, expectations, and any additional information you'd like us to know..." required>{{ old('proposal_message') }}</textarea>
                            @error('proposal_message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
    					</div>
    					
    					<div class="form-group">
    						<label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Additional Comments or Questions</label>
    						<textarea name="additional_comments" cols="30" rows="5" class="form-control @error('additional_comments') is-invalid @enderror" placeholder="Any additional comments, questions, or information you'd like to share...">{{ old('additional_comments') }}</textarea>
                            @error('additional_comments')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
    					</div>

                        <div class="form-group">
                            <label style="color: rgba(255,255,255,.9); margin-bottom: 8px; display: block;">Attach Proposal Document (Optional)</label>
                            <input type="file" name="proposal_document" class="form-control @error('proposal_document') is-invalid @enderror" accept=".pdf,.doc,.docx">
                            <small style="color: rgba(255,255,255,.75);">Accepted formats: PDF, DOC, DOCX (max 10MB).</small>
                            @error('proposal_document')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
    					</div>
    					
    					<div class="form-group mt-4">
    						<div class="form-check">
    							<input class="form-check-input @error('agreement') is-invalid @enderror" type="checkbox" name="agreement" id="agreement" value="1" {{ old('agreement') ? 'checked' : '' }} required style="margin-right: 8px;">
    							<label class="form-check-label" for="agreement" style="color: rgba(255,255,255,.9);">
    								I agree to be contacted by Adilisha regarding this partnership proposal and understand that my information will be kept confidential. *
    							</label>
                                @error('agreement')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
    						</div>
    					</div>
    					
    					<div class="form-group mt-5">
    						<input type="submit" value="Submit Partnership Proposal" class="btn btn-white py-3 px-5" style="font-size: 18px; font-weight: 600;">
    					</div>
    				</form>
    			</div>    			
    		</div>
    	</div>
    </section>

</x-landing-layout>
