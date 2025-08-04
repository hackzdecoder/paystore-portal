-- Gross Sales
-- Contracts & Availed package

SELECT SUM(availed_packages.amount_paid) AS gross_sales FROM contracts JOIN availed_packages ON contracts.client_id = availed_packages.client_id WHERE availed_packages.package_name = PREMIUM LITE (LT) && contracts.payment_status = 1

-- ========================================>

-- Clients & Contract Table

SELECT clients.client_id,
clients.name_of_franchisee,
clients.date_of_birth,
clients.date_of_birth,
clients.age, 
clients.place_of_birth,
clients.nationality, 
clients.present_address,
clients.permanent_address,
clients.zip_code,
clients.years_of_residency,
clients.email_address,
clients.primary_id,
clients.secondary_id

FROM clients INNER JOIN contracts

ON contracts.client_id = clients.client_id

WHERE clients.email_address


-- Clients & Contract Table Double Data

SELECT clients.client_id, clients.email_address FROM clients INNER JOIN contracts ON contracts.client_id = clients.client_id WHERE clients.email_address = 'data@yahoo.com' && contracts.contract_status = 1;


-- Client Validate

SELECT clients.client_id, clients.email_address, contracts.contract_status FROM clients INNER JOIN contracts ON contracts.client_id = clients.client_id WHERE clients.client_id = '3fa873c59d60935ce9c6e20f6b1c657e' && clients.email_address = 'data@yahoo.com' && contracts.contract_status = 1;


-- Packages

INSERT INTO `packages` (`id`, `package_id`, `package_image`, `package_title`, `created_at`, `updated_at`) VALUES (NULL, '745c6bbaf860cee9e8f75c03b0f3562b', 'gold-account.jpg', 'GOLD ACCOUNTS', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm')

-- Save Package Categories

INSERT INTO `package_categories` (`id`, `package_id`, `category_id`, `package_name`, `package_type`, `service_offers`, `package_inclusions`, `package_price`, `renewal_descriptions`, `upgrade_descriptions`, `created_at`, `updated_at`) VALUES (NULL, '745c6bbaf860cee9e8f75c03b0f3562b', '14d827ea8086c0d94cf289f3a529b9c6', 'GOLD', 'NONE', NULL, NULL, NULL, NULL, NULL, '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm')


INSERT INTO `packages` (`id`, `package_id`, `package_image`, `package_title`, `created_at`, `updated_at`) VALUES (NULL, '19bf91010142a720a6e25629561ec994', 'premium-account.jpg', 'PREMIUM ACCOUNTS', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'), (NULL, '7388a7289fbea7a12e989b874ec33d3e', 'silver-account.jpg', 'SILVER ACCOUNTS', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'), (NULL, '745c6bbaf860cee9e8f75c03b0f3562b', 'gold-account.jpg', 'GOLD ACCOUNTS', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm')



-- Client Contracts

SELECT clients.client_id,
clients.name_of_franchisee,
clients.date_of_birth,
clients.date_of_birth,
clients.age, 
clients.place_of_birth,
clients.nationality, 
clients.present_address,
clients.permanent_address,
clients.zip_code,
clients.years_of_residency,
clients.email_address,
clients.primary_id,
clients.secondary_id

FROM clients 

INNER JOIN contracts

ON contracts.client_id = clients.client_id

WHERE clients.client_id



-- Validate Availed Package

SELECT clients.client_id AS clientID, 
clients.email_address AS email, 
contracts.contract_status AS status,
availed_packages.package_name AS packageAvailed

FROM clients 

INNER JOIN contracts 

ON contracts.client_id = clients.client_id 

INNER JOIN availed_packages 

ON clients.client_id = availed_packages.client_id 

WHERE 

(clients.client_id = '6f451ff5035207641bd3f0365572e795' && clients.email_address = 'data1@gmail.com' && contracts.contract_status = 1)

&&

(availed_packages.package_name != 'ATM WITHDRAWAL')

ORDER BY availed_packages.id DESC LIMIT 1


-- NESTED JOIN TABLE

SELECT clients.client_id AS clientID, 
clients.email_address AS email,
contracts.contract_status AS status,
availed_packages.package_name AS packageName

FROM clients 

INNER JOIN (
SELECT * FROM availed_packages ORDER BY id DESC LIMIT 1
) 

availed_packages ON (availed_packages.client_id = clients.client_id )

INNER JOIN contracts 

ON contracts.client_id = clients.client_id  

WHERE 

(clients.client_id = '6f451ff5035207641bd3f0365572e795' && 
clients.email_address = 'data1@gmail.com' && 
contracts.contract_status = 1) &&

(availed_packages.package_name != 'ATM WITHDRAWAL' && 
availed_packages.package_name != 'CREDIT SWIPER')



SELECT clients.client_id AS clientID, 
clients.email_address AS email,
contracts.contract_status AS status,
availed_packages.package_name AS packageName

FROM clients 

INNER JOIN (

SELECT availed_packages.id, 
availed_packages.client_id, 
availed_packages.package_name 

FROM availed_packages

WHERE availed_packages.client_id = '6f451ff5035207641bd3f0365572e795'

ORDER BY id DESC LIMIT 1

) 

availed_packages ON (availed_packages.client_id = clients.client_id)


INNER JOIN (

SELECT contracts.id, 
contracts.client_id,
contracts.contract_status

FROM contracts

WHERE contracts.client_id = '6f451ff5035207641bd3f0365572e795'

ORDER BY id DESC LIMIT 1

) 

contracts ON (contracts.client_id = clients.client_id)


WHERE 

(clients.client_id = '6f451ff5035207641bd3f0365572e795' && clients.email_address = 'data1@gmail.com' && contracts.contract_status = 1) &&

(availed_packages.package_name != 'ATM WITHDRAWAL' && availed_packages.package_name != 'CREDIT SWIPER' && availed_packages.package_name != 'GOLD')



-- Packages

INSERT INTO `packages` (`id`, `package_id`, `package_image`, `package_title`, `created_at`, `updated_at`) VALUES (NULL, '19bf91010142a720a6e25629561ec994', 'premium-account.jpg', 'PREMIUM ACCOUNTS', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'), (NULL, '7388a7289fbea7a12e989b874ec33d3e', 'silver-account.jpg', 'SILVER ACCOUNTS', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'), (NULL, '14f062e97b569fb5b97177dafa484f73', 'gold-account.jpg', 'GOLD ACCOUNTS', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'), (NULL, 'acac717515efbc306e99037dbdfd5690', 'atm-withdrawal.jpg', 'ATM WITHDRAWAL', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm'), (NULL, 'bbc0e6b9e49ffad6faee00e31ce9676f', 'credit-swiper.jpg', 'CREDIT SWIPER', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm')


-- Client Contract

SELECT contracts.client_id,
contracts.term

FROM contracts

WHERE client_id = 'da9678d3c302e0701897327e009a3035'




-- Insert Package Service Offers

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES (NULL, '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'Airline Booking (Domestic & International)', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'Holiday Package', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'Hotel Booking', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'Car Rentals', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'Ferry Booking', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'Travel Insurance', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'Passport & Visa Processing', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'NBI Appointment', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'Apostille Assistance', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'Bus Booking', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'Hotel Helpline Booking', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'Itinerary Helpline Booking', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'Flying Helpline Ticket', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'f7b3dad77c3987ac72f8641de13035d5', 'PSA Assistance', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');


INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES (NULL, '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'Airline Booking (Domestic & International)', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'Holiday Package', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'Hotel Booking', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'Car Rentals', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'Ferry Booking', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'Travel Insurance', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'Passport & Visa Processing', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'NBI Appointment', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'Apostille Assistance', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'Bus Booking', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'Hotel Helpline Booking', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'Itinerary Helpline Booking', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'Flying Helpline Ticket', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');

INSERT INTO `package_service_offers` (`id`, `package_id`, `category_id`, `package_service_offer`, `created_at`, `updated_at`) VALUES ('', '19bf91010142a720a6e25629561ec994', 'b9ddc0f15da074c6057d320bed10092f', 'PSA Assistance', '2022-10-10 11:17:42 pm', '2022-10-10 11:17:42 pm');


SELECT clients.client_id,                            
                                clients.email_address,
                                clients.name_of_franchisee,
                                contracts.contract_status
                        
                        FROM clients 
                        
                        INNER JOIN contracts
                        
                        ON contracts.client_id = clients.client_id
                        
                        WHERE clients.email_address = 'alison.estayo@gmail.com' && contracts.contract_status = 1





INSERT INTO `availed_packages` (`id`, `client_id`, `package_name`, `years_of_term`, `package_price`, `amount_paid`, `created_at`, `updated_at`) VALUES (NULL, 'da9678d3c302e0701897327e009a3035', 'PREMIUM LITE (LT)', 'Life Time', '14990.00', '14990.00', '2022-10-29 05:21:39 pm', '2022-10-29 05:21:39 pm'), (NULL, 'da9678d3c302e0701897327e009a3035', 'SILVER PRO (3Y)', '3', '150000.00', '14990.00', '2022-10-29 05:21:39 pm', '2022-10-29 05:21:39 pm');

INSERT INTO `contracts` (`id`, `client_id`, `start_contract`, `end_contract`, `term`, `date_of_termination`, `contract_remarks`, `contract_status`, `payment_status`, `created_at`, `updated_at`) VALUES (NULL, 'da9678d3c302e0701897327e009a3035', NULL, NULL, 'LT', NULL, 'data', '1', '1', '2022-10-29 05:21:39 pm', '2022-10-29 05:21:39 pm'), (NULL, 'da9678d3c302e0701897327e009a3035', '2022-10-01', '2025-10-01', '3', NULL, 'data', '0', '0', '2022-10-29 05:21:39 pm', '2022-10-29 05:21:39 pm');


INSERT INTO `contracts` (`id`, `client_id`, `start_contract`, `end_contract`, `term`, `date_of_termination`, `contract_remarks`, `contract_status`, `payment_status`, `created_at`, `updated_at`) VALUES (NULL, 'da9678d3c302e0701897327e009a3035', NULL, NULL, 'LT', NULL, 'data', '1', '1', '2022-10-29 05:21:39 pm', '2022-10-29 05:21:39 pm');

INSERT INTO `availed_packages` (`id`, `client_id`, `package_name`, `years_of_term`, `package_price`, `amount_paid`, `created_at`, `updated_at`) VALUES (NULL, 'da9678d3c302e0701897327e009a3035', 'PREMIUM LITE (LT)', 'Life Time', '14990.00', '14990.00', '2022-10-29 05:21:39 pm', '2022-10-29 05:21:39 pm');




SELECT clients.client_id, 
        clients.email_address,
        availed_packages.package_name,
        contracts.contract_status,
        contracts.application_type,
        contracts.end_contract,
        contracts.date_of_termination

FROM clients 

INNER JOIN (

        SELECT availed_packages.id, 
                availed_packages.client_id, 
                availed_packages.package_name 
                
        FROM availed_packages
        
        WHERE availed_packages.client_id = 'da9678d3c302e0701897327e009a3035'
        
        ORDER BY id DESC LIMIT 1

) availed_packages ON (availed_packages.client_id = clients.client_id)            

INNER JOIN (

        SELECT contracts.id, 
                contracts.client_id,
                contracts.contract_status,
                contracts.application_type,
                contracts.end_contract,
                contracts.date_of_termination
                
        FROM contracts
        
        WHERE contracts.client_id = 'da9678d3c302e0701897327e009a3035'
        
        ORDER BY id DESC LIMIT 1

) contracts ON (contracts.client_id = clients.client_id)            

WHERE

contracts.contract_status = 1 &&

(clients.client_id = 'da9678d3c302e0701897327e009a3035' && clients.email_address = 'alison.estayo@gmail.com') &&

(availed_packages.package_name != 'ATM WITHDRAWAL' && availed_packages.package_name != 'CREDIT SWIPER' && contracts.application_type = 1)








SELECT clients.client_id, 
                    clients.name_of_franchisee,
                    clients.contact_no,
                    clients.email_address,
                    clients.application_status,
                    clients.date_time_application,
                    contracts.contract_status,
                    contracts.account_status,
                    contracts.application_type,
                    contracts.payment_status
            
            FROM clients 

            INNER JOIN (

                SELECT availed_packages.client_id
                        
                FROM availed_packages

                ORDER BY id DESC LIMIT 1

            ) availed_packages ON (availed_packages.client_id = clients.client_id)

            INNER JOIN (

                SELECT contracts.id, 
                        contracts.client_id,
                        contracts.contract_status,
                        contracts.account_status,
                        contracts.application_type,
                        contracts.payment_status
                        
                FROM contracts

                WHERE contracts.contract_status = 1
                
                ORDER BY id DESC LIMIT 1

            ) contracts ON (contracts.client_id = clients.client_id)

            INNER JOIN requirements 

            ON clients.client_id = requirements.client_id



DELETE clients, agents, approved_applications, authorized_representatives, authorized_representative_ids, availed_packages, bdo_bank_transfers, bpi_bank_transfers, cebuana_transfers, contracts, declined_applications, disapproved_applications, gcash_transfers, metro_bank_transfers, over_counter_transfers, paymaya_transfers, payment_slips, paypal_transfers, requirements, surveys, transactions

FROM clients 

LEFT JOIN agents

ON clients.client_id = agents.client_id

LEFT JOIN approved_applications

ON clients.client_id = approved_applications.client_id

LEFT JOIN authorized_representatives

ON clients.client_id = authorized_representatives.client_id

LEFT JOIN authorized_representative_ids

ON clients.client_id = authorized_representative_ids.client_id

LEFT JOIN availed_packages

ON clients.client_id = availed_packages.client_id

LEFT JOIN bdo_bank_transfers

ON clients.client_id = bdo_bank_transfers.client_id

LEFT JOIN bpi_bank_transfers

ON clients.client_id = bpi_bank_transfers.client_id

LEFT JOIN cebuana_transfers

ON clients.client_id = cebuana_transfers.client_id

LEFT JOIN contracts

ON clients.client_id = contracts.client_id

LEFT JOIN declined_applications

ON clients.client_id = declined_applications.client_id

LEFT JOIN disapproved_applications

ON clients.client_id = disapproved_applications.client_id

LEFT JOIN gcash_transfers

ON clients.client_id = gcash_transfers.client_id

LEFT JOIN metro_bank_transfers

ON clients.client_id = metro_bank_transfers.client_id

LEFT JOIN over_counter_transfers

ON clients.client_id = over_counter_transfers.client_id

LEFT JOIN paymaya_transfers

ON clients.client_id = paymaya_transfers.client_id

LEFT JOIN payment_slips

ON clients.client_id = payment_slips.client_id

LEFT JOIN paypal_transfers

ON clients.client_id = paypal_transfers.client_id

LEFT JOIN requirements

ON clients.client_id = requirements.client_id

LEFT JOIN surveys

ON clients.client_id = surveys.client_id

LEFT JOIN transactions

ON clients.client_id = transactions.client_id

WHERE clients.client_id = 'fe600b6bb2e27fa35b38efab77764171'