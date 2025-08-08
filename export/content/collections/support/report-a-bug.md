---
id: a41bbaf6-5942-4ccb-946c-983e1a49fcb9
blueprint: support
title: 'Report a bug'
author: 27ac8a8a-2910-46d6-8df7-032fa281424a
updated_by: 27ac8a8a-2910-46d6-8df7-032fa281424a
updated_at: 1753703011
category: other
summary: 'If you’ve found something that isn’t working as expected, we’d love to hear about it! Use the form below to describe the issue in detail so we can investigate and fix it. The more specific you are, the easier it is for us to track down the problem. Thanks for helping us improve!'
---
{{ if settings:contact_form  == "formspree" }}
<fieldset id="my-form" action="https://formspree.io/f/{{ settings:form_id}}" method="POST" class="px-6 pb-24 sm:pb-32 lg:px-8">
    <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2 ">
        <div class="sm:col-span-2">
            <label for="bug-title" class="block text-sm font-semibold leading-6">Bug Title</label>
            <div class="mt-2.5">
                <input type="text" name="bug-title" id="bug-title" class="input-base" placeholder="Short summary of the bug" required>
            </div>
        </div>
        <div>
            <label for="game-version" class="block text-sm font-semibold leading-6">Game Version</label>
            <div class="mt-2.5">
                <input type="text" name="game-version" id="game-version" class="input-base" placeholder="e.g. v1.2.3" required>
            </div>
        </div>
        <div>
            <label for="email" class="block text-sm font-semibold leading-6">Email (optional)</label>
            <div class="mt-2.5">
                <input type="email" name="email" id="email" autocomplete="email" class="input-base" placeholder="Your email (if you want a reply)">
            </div>
        </div>
        <div class="sm:col-span-2">
            <label for="steps" class="block text-sm font-semibold leading-6">Steps to Reproduce</label>
            <div class="mt-2.5">
                <textarea name="steps" id="steps" rows="3" class="input-base" placeholder="Describe the steps to reproduce the bug" required></textarea>
            </div>
        </div>
        <div class="sm:col-span-2">
            <label for="expected" class="block text-sm font-semibold leading-6">Expected Result</label>
            <div class="mt-2.5">
                <textarea name="expected" id="expected" rows="2" class="input-base" placeholder="What did you expect to happen?" required></textarea>
            </div>
        </div>
        <div class="sm:col-span-2">
            <label for="actual" class="block text-sm font-semibold leading-6">Actual Result</label>
            <div class="mt-2.5">
                <textarea name="actual" id="actual" rows="2" class="input-base" placeholder="What actually happened?" required></textarea>
            </div>
        </div>
    </div>
    <div class="sm:col-span-2 mt-8">
        <label class="cursor-pointer flex gap-4" for="privacy-policy">
            <input type="checkbox" class="checkbox checkbox-success mt-2" id="privacy-policy"/>
            <span class="label-text">I consent to {{ settings:name }} storing and processing my personal data in order to respond to my inquiry. I understand that my data will not be shared with third parties and will be handled in accordance with the <a href="/privacy-policy">privacy policy</a>. I can request to have my data deleted at any time.
            </span>
        </label>
    </div>
    <div class="mt-8 ">
        <button id="my-form-button" type="submit" class="btn btn-primary w-full" disabled>Send bug report</button>
        <p id="my-form-status"></p>
    </div>
    <script>
      document.getElementById('privacy-policy').addEventListener('change', function() {
        document.getElementById('my-form-button').disabled = !this.checked;
      });
    </script>
</fieldset>
{{ /if }}
{{ if settings:contact_form  == "default" }}
{{ form:report_a_bug }}
 <fieldset class="fieldset bg-base-200 rounded-box border border-base-300 p-4">
         {{ if success }}
        <div class="bg-success text-success-content p-2">
            {{ success }}
        </div>
    {{ else }}
    {{ sections }}
    {{ if errors }}
            <div class="bg-warning text-warning-content p-2">
                {{ errors }}
                    {{ value }}<br>
                {{ /errors }}
            </div>
        {{ /if }}
            <legend class="fieldset-legend">{{ title }}</legend>
            {{ fields }}
                <label>{{ display }}</label>
                {{if type == "text" or type == "textarea"}}
                <input type="{{ type }}" name="{{ handle }}" id="{{handle}}" value="{{value}}" class="{{if type == "text" }}input{{else}}textarea{{/if}} w-full">
                {{/if}}
            {{ /fields }}
    {{ /sections }}
    <button class="btn btn-neutral mt-4">Submit</button>
    {{ /if }}
    </fieldset>
{{ /form:report_a_bug }}
{{ /if }}