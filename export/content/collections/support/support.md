---
id: 809707e7-9e02-496f-b08e-924581195bc5
blueprint: support
title: 'Welcome to {{ game:title }} support pages'
author: 27ac8a8a-2910-46d6-8df7-032fa281424a
updated_by: 27ac8a8a-2910-46d6-8df7-032fa281424a
updated_at: 1753702973
category: general
template: templates/support
summary: |-
  Explore a range of common solutions to issues related to {{ game:title }}
  If you don’t find what you’re looking for, click “connect” to reach our team directly.
related_links:
  -
    id: mawfswh4
    label: '{{game:title}} Landing page'
    url: /
  -
    id: mawg47a5
    label: Connect
    url: /connect
---
{{ selectedImage = game:media | first }}
{{asset url="{{selectedImage:image}}"}}
    <img src="{{ glide src='{{ url }}' width='800' fit='crop_focal' }}" alt="{{ alt }}"/>
{{/asset}}