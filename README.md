# Testing HTMX in (Drupal) Core

Following DrupalCon Vienna 2025, I wanted to test HTMX features added in Drupal Core 11.3

So this tiny module, highly inspired from the [@nod_ blog post](https://tresbien.tech/blog/how-use-htmx-forms-drupal-113/), loads taxonomy terms from a hierarchical vocabulary "Brands and models" (brands_and_models) and displays a form with 2 select lists, when you change the selected brand the models are reloaded in the second list.