<style>
    #contactFormModal .modal-content {
        overflow: hidden;
        border: 0;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(15, 23, 42, .2);
    }

    #contactFormModal .modal-header {
        align-items: center;
        padding: 18px 24px;
        border: 0;
        background: #eff6ff;
        color: #172554;
    }

    #contactFormModal .contact-modal-close {
        margin-left: auto;
        padding: 4px 8px;
        border: 0;
        background: transparent;
        color: #334155;
        font-size: 26px;
        line-height: 1;
    }

    #contactFormModal .modal-body {
        padding: 24px;
    }

    #contactFormModal .form-group {
        margin-bottom: 16px;
    }

    #contactFormModal .form-control {
        border-radius: 8px;
    }

    #contactFormModal .modal-footer {
        padding: 14px 24px;
        background: #f8fafc;
    }

    #contactFormModal .help-block {
        color: #b91c1c;
    }
</style>

<style>
    #open-contact-popup {
        padding: 13px 24px;
        border: 1px solid #f59e0b;
        border-radius: 12px;
        background-color: #f59e0b;
        color: #1c1917;
        font-weight: 700;
        box-shadow: 0 6px 16px rgba(245, 158, 11, .24);
        transition: background-color .2s ease, box-shadow .2s ease;
    }

    #open-contact-popup:hover {
        background-color: #fbbf24;
        box-shadow: 0 8px 20px rgba(245, 158, 11, .32);
    }

    #open-contact-popup:focus-visible {
        outline: 2px solid #92400e;
        outline-offset: 3px;
    }
</style>

<p id="contact-popup-error" class="text-danger mt-2" role="alert" hidden></p>

<div class="modal fade" id="contactFormModal" tabindex="-1"
     role="dialog" aria-labelledby="contactFormModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="" method="post"  class="register_form" autocomplete="off"
                  onsubmit="return contactController.dataSaveForm(this)">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="contactFormModalTitle">Contact Our Team</h5>
                    <button type="button" class="contact-modal-close" data-contact-close aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="quform-elements">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="quform-element form-group">
                                    <label for="popup-contact-name">
                                        Your Name <span class="quform-required text-danger">*</span>
                                    </label>
                                    <div class="quform-input">
                                        <input id="popup-contact-name" name="name" type="text"
                                               class="form-control" autocomplete="name"
                                               placeholder="Enter your name">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="quform-element form-group">
                                    <label for="popup-contact-email">
                                        Your Email <span class="quform-required text-danger">*</span>
                                    </label>
                                    <div class="quform-input">
                                        <input id="popup-contact-email" name="email" type="email"
                                               class="form-control" autocomplete="email"
                                               placeholder="Enter your email" >
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="quform-element form-group">
                                    <label for="popup-contact-mobile">Contact Number</label>
                                    <div class="quform-input">
                                        <input id="popup-contact-mobile" name="mobile" type="tel"
                                               class="form-control" autocomplete="tel" maxlength="16"
                                               placeholder="Enter your phone number">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="quform-element form-group">
                                    <label for="popup-contact-service">
                                      Enter Service <span class="quform-required text-danger">*</span>
                                    </label>
                                    <div class="quform-input">

                                    <input id="popup-contact-service" name="service" type="tel"
                                               class="form-control" autocomplete="tel" maxlength="16"
                                               placeholder="Enter your service">
                                        
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="quform-element form-group mb-0">
                                    <label for="popup-contact-message">
                                        Message <span class="quform-required text-danger">*</span>
                                    </label>
                                    <div class="quform-input">
                                        <textarea id="popup-contact-message" name="message"
                                                  class="form-control" rows="4"
                                                  placeholder="Tell us about your project" ></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-contact-close>
                        Close
                    </button>

                    <div class="quform-submit-inner">
                        <input type="reset" class="resetData d-none">
                        <button type="submit" name="submit" class="btn btn-primary">
                            Send Message
                        </button>
                    </div>

                    <div class="quform-loading-wrap">
                        <span class="quform-loading"></span>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const trigger = document.getElementById('open-contact-popup');
    const modal = document.getElementById('contactFormModal');
    const error = document.getElementById('contact-popup-error');

    // Keep the modal outside containers that can clip or cover it.
    document.body.appendChild(modal);

    function controlModal(action) {
        const Modal = window.bootstrap?.Modal;
        const $ = window.jQuery;

        if (typeof Modal?.getOrCreateInstance === 'function') {
            Modal.getOrCreateInstance(modal)[action]();
        } else if (typeof $?.fn?.modal === 'function') {
            $(modal).modal(action);
        } else {
            error.textContent = 'The contact form could not open because Bootstrap modal JavaScript is missing.';
            error.hidden = false;
            return;
        }

        error.hidden = true;
    }

    trigger.addEventListener('click', () => controlModal('show'));

    modal.querySelectorAll('[data-contact-close]').forEach(button => {
        button.addEventListener('click', () => controlModal('hide'));
    });

    if (typeof window.bootstrap?.Modal?.getOrCreateInstance === 'function') {
        modal.addEventListener('hidden.bs.modal', () => trigger.focus());
    } else if (typeof window.jQuery?.fn?.modal === 'function') {
        window.jQuery(modal).on('hidden.bs.modal', () => trigger.focus());
    }
})();
</script>

<style>
    .close{

      margin-left: auto;
        padding: 4px 8px;
        border: 0;
        background: transparent;
        color: #334155;
        font-size: 26px;
        line-height: 1;
        display: flex;
    }
</style>

<div id="successMessage" class="modal fade" role="dialog" data-backdrop="static">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-body">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>

 




<div class="imgclass"></div>
<h3 style="text-align: center; font-size: 21px; font-weight: 600; margin-top: 16px;">Thank you for reaching out to us.</h3>
<div class="successhtml"></div>
<div class="failedhtml"></div>
</div>
</div>
</div>
</div>

