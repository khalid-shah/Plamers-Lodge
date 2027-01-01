<?php

if (!defined('ABSPATH')) {
    exit;
}

class Mews_Connector_Sync
{
    public static function init(): void
    {
        add_action('mews_connector_scheduled_sync', [self::class, 'run_scheduled']);
    }

    public static function run_scheduled(): void
    {
        try {
            self::run();
        } catch (Throwable $e) {
            mews_connector_log('Scheduled sync failed', ['error' => $e->getMessage()]);
        }
    }

    public static function run(): array
    {
        $client = new Mews_Connector_Client();
        $summary = [
            'properties' => 0,
            'services' => 0,
            'rooms' => 0,
            'products' => 0,
        ];

        $enterprises = [];
        try {
            $enterprises = $client->paginate('enterprises/getAll', [], 'Enterprises');
        } catch (Throwable $e) {
            mews_connector_log('enterprises/getAll unavailable, falling back to configuration/get', ['error' => $e->getMessage()]);
            $configuration = $client->test_connection();
            if (!empty($configuration['Enterprise']) && is_array($configuration['Enterprise'])) {
                $enterprises[] = $configuration['Enterprise'];
            }
        }
        $property_ids = [];

        foreach ($enterprises as $enterprise) {
            $enterprise_id = (string) ($enterprise['Id'] ?? '');
            if ($enterprise_id === '') {
                continue;
            }

            $configuration = [];
            try {
                $configuration = $client->request('configuration/get', ['EnterpriseId' => $enterprise_id]);
            } catch (Throwable $e) {
                mews_connector_log('configuration/get failed', ['enterprise' => $enterprise_id, 'error' => $e->getMessage()]);
            }

            $source = $configuration['Enterprise'] ?? $enterprise;
            $address = mews_connector_format_address($source['Address'] ?? ($enterprise['Address'] ?? null));
            $post_id = mews_connector_upsert_post(
                'mews_property',
                $enterprise_id,
                [
                    'post_title' => (string) ($source['Name'] ?? $enterprise['Name'] ?? 'Property'),
                    'post_content' => $address,
                    'post_excerpt' => (string) ($source['Email'] ?? ''),
                ],
                [
                    '_mews_enterprise_id' => $enterprise_id,
                    '_mews_phone' => (string) ($source['Phone'] ?? ''),
                    '_mews_email' => (string) ($source['Email'] ?? ''),
                    '_mews_website' => (string) ($source['WebsiteUrl'] ?? ''),
                    '_mews_timezone' => (string) ($source['TimeZoneIdentifier'] ?? ''),
                    '_mews_address' => $address,
                    '_mews_logo_image_id' => (string) ($source['LogoImageId'] ?? ''),
                    '_mews_cover_image_id' => (string) ($source['CoverImageId'] ?? ''),
                ]
            );

            if ($post_id) {
                $property_ids[$enterprise_id] = $post_id;
                $summary['properties']++;
                self::maybe_attach_image($client, $post_id, (string) ($source['CoverImageId'] ?? $source['LogoImageId'] ?? ''));
            }
        }

        $services = $client->paginate('services/getAll', [], 'Services');
        $service_ids = [];
        $service_posts = [];

        foreach ($services as $service) {
            $service_id = (string) ($service['Id'] ?? '');
            if ($service_id === '') {
                continue;
            }
            $name = mews_connector_localized($service['Names'] ?? null, (string) ($service['Name'] ?? 'Service'));
            $enterprise_id = (string) ($service['EnterpriseId'] ?? '');
            $post_id = mews_connector_upsert_post(
                'mews_service',
                $service_id,
                [
                    'post_title' => $name,
                    'post_content' => '',
                ],
                [
                    '_mews_service_id' => $service_id,
                    '_mews_enterprise_id' => $enterprise_id,
                    '_mews_property_id' => $property_ids[$enterprise_id] ?? 0,
                    '_mews_is_active' => !empty($service['IsActive']) ? 1 : 0,
                    '_mews_service_type' => (string) ($service['Data']['Discriminator'] ?? $service['Type'] ?? ''),
                ]
            );
            if ($post_id) {
                $service_ids[] = $service_id;
                $service_posts[$service_id] = $post_id;
                $summary['services']++;
            }
        }

        $bookable_service_ids = [];
        foreach ($services as $service) {
            $type = (string) ($service['Data']['Discriminator'] ?? $service['Type'] ?? '');
            if ($type === 'Bookable' || $type === 'Reservable') {
                $bookable_service_ids[] = (string) $service['Id'];
            }
        }
        if (!$bookable_service_ids) {
            $bookable_service_ids = $service_ids;
        }

        $categories = [];
        foreach (array_chunk($bookable_service_ids, 100) as $chunk) {
            if (!$chunk) {
                continue;
            }
            $categories = array_merge(
                $categories,
                $client->paginate('resourceCategories/getAll', [
                    'ServiceIds' => $chunk,
                    'ActivityStates' => ['Active'],
                ], 'ResourceCategories')
            );
        }

        $category_ids = [];
        $room_posts = [];
        foreach ($categories as $category) {
            $category_id = (string) ($category['Id'] ?? '');
            $type = (string) ($category['Type'] ?? 'Room');
            if ($category_id === '' || ($type !== '' && $type !== 'Room')) {
                continue;
            }
            $name = mews_connector_localized($category['Names'] ?? null, 'Room');
            $description = mews_connector_localized($category['Descriptions'] ?? null, '');
            $enterprise_id = (string) ($category['EnterpriseId'] ?? '');
            $service_id = (string) ($category['ServiceId'] ?? '');
            $post_id = mews_connector_upsert_post(
                'mews_room',
                $category_id,
                [
                    'post_title' => $name,
                    'post_content' => $description,
                    'post_excerpt' => $description,
                ],
                [
                    '_mews_category_id' => $category_id,
                    '_mews_enterprise_id' => $enterprise_id,
                    '_mews_service_id' => $service_id,
                    '_mews_property_id' => $property_ids[$enterprise_id] ?? 0,
                    '_mews_capacity' => (int) ($category['Capacity'] ?? 0),
                    '_mews_extra_capacity' => (int) ($category['ExtraCapacity'] ?? 0),
                    '_mews_classification' => (string) ($category['Classification'] ?? ''),
                    '_mews_ordering' => (int) ($category['Ordering'] ?? 0),
                ]
            );
            if ($post_id) {
                $category_ids[] = $category_id;
                $room_posts[$category_id] = $post_id;
                $summary['rooms']++;
            }
        }

        $image_assignments = [];
        foreach (array_chunk($category_ids, 100) as $chunk) {
            if (!$chunk) {
                continue;
            }
            $image_assignments = array_merge(
                $image_assignments,
                $client->paginate('resourceCategoryImageAssignments/getAll', [
                    'ResourceCategoryIds' => $chunk,
                    'ActivityStates' => ['Active'],
                ], 'ResourceCategoryImageAssignments')
            );
        }

        usort($image_assignments, static function ($a, $b) {
            return ((int) ($a['Ordering'] ?? 0)) <=> ((int) ($b['Ordering'] ?? 0));
        });

        $assigned = [];
        $pending_images = [];
        foreach ($image_assignments as $assignment) {
            $category_id = (string) ($assignment['CategoryId'] ?? '');
            $image_id = (string) ($assignment['ImageId'] ?? '');
            if ($category_id === '' || $image_id === '' || isset($assigned[$category_id]) || empty($room_posts[$category_id])) {
                continue;
            }
            if (has_post_thumbnail($room_posts[$category_id])) {
                $assigned[$category_id] = true;
                continue;
            }
            $pending_images[$category_id] = $image_id;
            $assigned[$category_id] = true;
        }
        self::attach_images($client, $room_posts, $pending_images);

        $products = [];
        foreach (array_chunk($service_ids, 100) as $chunk) {
            if (!$chunk) {
                continue;
            }
            $products = array_merge(
                $products,
                $client->paginate('products/getAll', [
                    'ServiceIds' => $chunk,
                ], 'Products')
            );
        }

        foreach ($products as $product) {
            $product_id = (string) ($product['Id'] ?? '');
            if ($product_id === '') {
                continue;
            }
            $name = mews_connector_localized($product['Names'] ?? null, (string) ($product['Name'] ?? 'Product'));
            $description = mews_connector_localized($product['Descriptions'] ?? null, (string) ($product['Description'] ?? ''));
            $service_id = (string) ($product['ServiceId'] ?? '');
            $price = $product['Price']['GrossValue'] ?? ($product['Price']['NetValue'] ?? '');
            $currency = (string) ($product['Price']['Currency'] ?? '');
            $post_id = mews_connector_upsert_post(
                'mews_product',
                $product_id,
                [
                    'post_title' => $name,
                    'post_content' => $description,
                ],
                [
                    '_mews_product_id' => $product_id,
                    '_mews_service_id' => $service_id,
                    '_mews_service_post_id' => $service_posts[$service_id] ?? 0,
                    '_mews_price' => $price,
                    '_mews_currency' => $currency,
                    '_mews_is_active' => !empty($product['IsActive']) ? 1 : 0,
                ]
            );
            if ($post_id) {
                $summary['products']++;
            }
        }

        update_option('mews_connector_last_sync', gmdate('c'), false);
        return $summary;
    }

    private static function maybe_attach_image(Mews_Connector_Client $client, int $post_id, string $image_id): void
    {
        if ($image_id === '' || has_post_thumbnail($post_id)) {
            return;
        }
        self::attach_images($client, ['single' => $post_id], ['single' => $image_id]);
    }

    private static function attach_images(Mews_Connector_Client $client, array $posts_by_key, array $images_by_key): void
    {
        if (!$images_by_key) {
            return;
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        foreach (array_chunk($images_by_key, 20, true) as $chunk) {
            $payload = [];
            foreach ($chunk as $image_id) {
                $payload[] = [
                    'ImageId' => $image_id,
                    'Width' => 1200,
                    'Height' => 800,
                    'ResizeMode' => 'Cover',
                ];
            }

            try {
                $response = $client->request('images/getUrls', ['Images' => $payload]);
            } catch (Throwable $e) {
                mews_connector_log('images/getUrls failed', ['error' => $e->getMessage()]);
                continue;
            }

            $urls = [];
            foreach (($response['ImageUrls'] ?? []) as $row) {
                if (!empty($row['ImageId']) && !empty($row['Url'])) {
                    $urls[$row['ImageId']] = $row['Url'];
                }
            }

            foreach ($chunk as $key => $image_id) {
                $post_id = (int) ($posts_by_key[$key] ?? 0);
                $url = $urls[$image_id] ?? '';
                if (!$post_id || !$url || has_post_thumbnail($post_id)) {
                    continue;
                }
                $attachment_id = media_sideload_image($url, $post_id, null, 'id');
                if (!is_wp_error($attachment_id)) {
                    set_post_thumbnail($post_id, (int) $attachment_id);
                    update_post_meta($post_id, '_mews_image_id', $image_id);
                }
            }
        }
    }
}
