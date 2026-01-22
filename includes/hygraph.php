<?php
/**
 * Hygraph GraphQL API Helper Functions
 * Fetches data from Hygraph CMS using cURL
 */

require_once __DIR__ . '/../config.php';

/**
 * Execute a GraphQL query against Hygraph
 * 
 * @param string $query The GraphQL query string
 * @param array $variables Optional query variables
 * @return array|null The decoded JSON response data or null on failure
 */
function hygraph_query($query, $variables = []) {
    $endpoint = HYGRAPH_ENDPOINT;
    
    $payload = json_encode([
        'query' => $query,
        'variables' => (object)$variables // Cast to object so empty array becomes {} not []
    ]);
    
    $ch = curl_init($endpoint);
    
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json'
            // Note: CDN endpoint is public, no auth needed
        ],
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_CAINFO => __DIR__ . '/../cacert.pem', // CA certificate bundle for SSL verification
        CURLOPT_TIMEOUT => 30
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    
    curl_close($ch);
    
    if ($error) {
        error_log("Hygraph cURL error: " . $error);
        return null;
    }
    
    if ($httpCode !== 200) {
        error_log("Hygraph HTTP error: " . $httpCode . " - " . $response);
        return null;
    }
    
    $data = json_decode($response, true);
    
    if (isset($data['errors'])) {
        error_log("Hygraph GraphQL errors: " . json_encode($data['errors']));
        return null;
    }
    
    return $data['data'] ?? null;
}

/**
 * Get all slideshow data
 */
function get_slideshow() {
    $query = '
        query GetSlides {
            ieeeSideshows {
                id
                title: headertitle
                uniname: universityname
                tagline: tagline
                sideshowImages {
                    url
                }
            }
        }
    ';
    
    $data = hygraph_query($query);
    return $data['ieeeSideshows'] ?? [];
}

/**
 * Get all events
 */
function get_events() {
    $query = '
        query GetEvents {
            events {
                id
                title
                description
                date
                coverImage {
                    url
                }
                otherImages {
                    url
                }
            }
        }
    ';
    
    $data = hygraph_query($query);
    return $data['events'] ?? [];
}

/**
 * Get all staff members (Executive Committee)
 */
function get_staff() {
    $query = '
        query GetStaff {
            directorBoards {
                id
                name
                post
                department
                linkdn
                email
                profilePicture {
                    url
                }
            }
        }
    ';
    
    $data = hygraph_query($query);
    return $data['directorBoards'] ?? [];
}

/**
 * Get all news items
 */
function get_news() {
    $query = '
        query GetNews {
            newsmodels {
                id
                newheader
                newsDescription
                newsUrl
                newsDate
                coverImage {
                    url
                }
            }
        }
    ';
    
    $data = hygraph_query($query);
    return $data['newsmodels'] ?? [];
}

/**
 * Get all newsletters
 */
function get_newsletters() {
    $query = '
        query GetNewsletters {
            newsletters {
                id
                title
                coverpage {
                    url
                }
                letterPdf {
                    url
                }
            }
        }
    ';
    
    $data = hygraph_query($query);
    return $data['newsletters'] ?? [];
}
