---
id: 1de81cc7-6136-4b3c-ab52-556ed01d7999
blueprint: support
title: 'System Requirements'
author: 27ac8a8a-2910-46d6-8df7-032fa281424a
updated_by: 27ac8a8a-2910-46d6-8df7-032fa281424a
updated_at: 1753702989
category: install
summary: 'Make sure your device meets the minimum and recommended specifications to run our game smoothly. This includes supported operating systems, hardware requirements, browser compatibility, and any necessary software dependencies.'
show_in:
  - game
template: templates/support
---
{{ if game:platforms:0:minimum }}
<div>
    {{ game:platforms }}
        {{ if minimum }}
            <div>
                <div class="flex items-center gap-2 text-primary">
                    <h4 class="text-lg font-semibold">{{ platform_name | upper }}</h4>
                </div>
                <div class="mt-4">
                    <h5 class="font-bold">Minimum</h5>
                    <dl class="mt-2 space-y-1">
                        {{ minimum }}
                        <div class="flex justify-between">
                            <dt class="font-medium opacity-70">{{ title }}</dt>
                            <dd>{{ data }}</dd>
                        </div>
                        {{ /minimum }}
                    </dl>
                </div>
                <div class="mt-4">
                    <h5 class="font-bold">Recommended</h5>
                    <dl class="mt-2 space-y-2">
                        {{ recommended }}
                        <div class="flex justify-between">
                            <dt class="font-medium opacity-70">{{ title }}</dt>
                            <dd>{{ data }}</dd>
                        </div>
                        {{ /recommended }}
                    </dl>
                </div>
            </div>
        {{ /if }}
    {{ /game:platforms }}
</div>
{{ /if }}