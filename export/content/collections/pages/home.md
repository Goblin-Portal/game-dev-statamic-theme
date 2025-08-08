---
id: home
blueprint: pages
title: Home
template: default
author: 27ac8a8a-2910-46d6-8df7-032fa281424a
updated_by: 27ac8a8a-2910-46d6-8df7-032fa281424a
updated_at: 1753710850
show_header: false
bard_field:
  -
    type: set
    attrs:
      id: maqtc9s5
      values:
        type: hero-background
        center_content: false
        show_game_logo: true
        show_game_status: true
        show_main_focus: true
        show_secondary_focus: true
        title: '{{settings:selected_game:title}}'
        description: '{{settings:selected_game:description}}'
        dim_background: true
        show_game_rating: true
        show_in:
          - game
        limit_height: false
        color: none
        show_default_background: true
  -
    type: set
    attrs:
      id: mbau93ja
      values:
        type: hero-tagline
        title: '{{ settings:tagline }}'
        center_content: false
        show_main_focus: true
        show_secondary_focus: true
        dim_background: true
        show_in:
          - game_studio
        color: none
        show_default_background: false
  -
    type: set
    attrs:
      id: mbes8sho
      values:
        type: follow-simple
        title: 'Follow us'
        show_in:
          - game_studio
        color: none
        show_default_background: false
        dim_background: true
        center_content: false
  -
    type: set
    attrs:
      id: mbesf0xp
      values:
        type: games-box
        show_in:
          - game_studio
        type_of_items: game
        limit: 3
        size: large
        color: none
        show_default_background: false
        dim_background: true
        center_content: false
        hide_box_title: false
  -
    type: set
    attrs:
      id: mbf2wzj5
      values:
        type: games-box
        show_in:
          - game_studio
        type_of_items: game_asset
        limit: 3
        size: small
        color: none
        show_default_background: false
        dim_background: true
        center_content: false
        hide_box_title: false
  -
    type: set
    attrs:
      id: maqtcedv
      values:
        type: content-highlight
        title: 'About the game'
        description: '{{ game:intro:long }}'
        statement: '{{ game:statements | first }}'
        show_in:
          - game
        color: none
        show_default_background: false
        dim_background: true
        center_content: false
  -
    type: set
    attrs:
      id: maqtcrnf
      values:
        type: media-slideshow
        title: Media
        show_in:
          - game
        color: none
        show_default_background: false
        dim_background: true
        center_content: false
  -
    type: set
    attrs:
      id: maqtd0nh
      values:
        type: feature-box
        title: Features
        description: 'A list of features for {{ game:title }}'
        show_in:
          - game
        color: base-200
        show_default_background: false
        dim_background: true
        center_content: false
  -
    type: set
    attrs:
      id: maqtd5u7
      values:
        type: data-game
        show_in:
          - game
        color: none
        show_default_background: false
        dim_background: true
        center_content: false
  -
    type: set
    attrs:
      id: maqtde0x
      values:
        type: cta-review
        title: '{{ game:statements[0] }}'
        description: '{{ game:statements[1] }}'
        show_in:
          - game
        color: none
        show_default_background: false
        dim_background: true
        center_content: false
  -
    type: set
    attrs:
      id: maqtdnj9
      values:
        type: testimonials-two
        show_in:
          - game
        color: none
        show_default_background: false
        dim_background: true
        center_content: false
  -
    type: set
    attrs:
      id: mbf4wh61
      values:
        type: news-list
        amount: 20
        show_in:
          - game_studio
        color: none
        show_default_background: false
        dim_background: true
        center_content: false
  -
    type: set
    attrs:
      id: mbgcxze3
      values:
        type: cta-box
        title: 'Crafting Worlds, One Pixel at a Time'
        description: 'We create unique, story-rich games with pixel-perfect charm and gameplay that sticks.'
        show_in:
          - game_studio
        color: none
        show_default_background: false
        dim_background: true
        center_content: false
---
