---
id: 014280ed-dfea-4480-bae7-885ec6c31df7
blueprint: page
title: About
show_header: false
author: 27ac8a8a-2910-46d6-8df7-032fa281424a
template: default
updated_by: 27ac8a8a-2910-46d6-8df7-032fa281424a
updated_at: 1754479037
bard_field:
  -
    type: set
    attrs:
      id: maqwlxw3
      values:
        type: hero-background
        center_content: true
        show_game_logo: false
        show_game_status: false
        show_main_focus: false
        show_secondary_focus: false
        dim_background: true
        title: '{{ settings:tagline }}'
        show_game_rating: false
        limit_height: false
        color: none
        show_default_background: true
        default_title: true
  -
    type: set
    attrs:
      id: maurbrjz
      values:
        type: content-intro
        title: 'About{{if settings:site_type == "game" }} {{ settings:selected_game:title }}{{/if}}'
        description: '{{ settings:about }}'
        size: Large
  -
    type: set
    attrs:
      id: maurgcsg
      values:
        type: content-screenshot
  -
    type: set
    attrs:
      id: maurvzwg
      values:
        type: content-intro
        title: Story
        description: '{{settings:story}}'
        size: medium
  -
    type: set
    attrs:
      id: maurwhyr
      values:
        type: cta-review
        title: '{{ settings:selected_game:statements[0] }}'
        description: '{{ settings:selected_game:statements[1] }}'
        color: none
        show_default_background: false
        dim_background: true
        show_in:
          - game
        center_content: false
icon: about
color: none
show_default_background: false
dim_background: true
---
