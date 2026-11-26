<?php

return [
    // Header & Navigation Campaigns
    'campaign_list_title' => 'Campaign List',
    'campaign_list_desc' => 'Manage all marketing campaigns, promotional channels, budgets, and schedules.',
    'running_campaigns_title' => 'Running Campaigns',
    'running_campaigns_desc' => 'Monitor campaigns that are currently actively running.',
    'running_badge' => 'Running',
    'add_campaign' => 'Create Campaign',
    'create_campaign_title' => 'Create New Campaign',
    'create_campaign_desc' => 'Plan promotional targets, budget allocation, and marketing channels.',
    'edit_campaign' => 'Edit Campaign',

    // Campaign Filter
    'search' => 'Search',
    'search_placeholder' => 'Search by name or objective...',
    'brand' => 'Brand',
    'all_brands' => 'All Brands',
    'channel' => 'Channel',
    'all_channels' => 'All Channels',
    'channel_outbound' => 'Outbound',
    'channel_ads' => 'Paid Ads',
    'status' => 'Status',
    'all_status' => 'All Status',
    'filter' => 'Filter',
    'reset_filter' => 'Reset Filter',

    // Campaign Status
    'status_draft' => 'Draft',
    'status_running' => 'Running',
    'status_paused' => 'Paused',
    'status_completed' => 'Completed',

    // Campaign Table Columns
    'campaign_col' => 'Campaign',
    'brand_product_col' => 'Brand & Product',
    'channel_col' => 'Channel',
    'period_col' => 'Period',
    'status_col' => 'Status',
    'actions_col' => 'Actions',
    'detail' => 'Detail',
    'edit' => 'Edit',
    'all_products' => 'All Products',

    // Campaign Empty States
    'empty_campaign_list' => 'No marketing campaigns yet.',
    'empty_running_campaigns' => 'No campaigns currently running.',
    'empty_filtered_campaigns' => 'No campaigns match the filter.',

    // Header & Stats WhatsApp Broadcast
    'broadcast_title' => 'WhatsApp Broadcast',
    'broadcast_desc' => 'Manage scheduled WhatsApp message delivery to consented contacts.',
    'add_broadcast' => 'Create Broadcast',
    'create_broadcast_title' => 'Create New Broadcast',
    'create_broadcast_desc' => 'Select target segment, write message text, and set delivery schedule.',
    'stat_total_broadcast' => 'Total Broadcasts',
    'stat_total_broadcast_desc' => 'All archived broadcasts',
    'stat_running' => 'Running',
    'stat_running_desc' => 'Currently processed by scheduler',
    'stat_sent' => 'Messages Sent',
    'stat_sent_desc' => 'Verified by gateway',
    'stat_stopped' => 'Delivery Stopped',
    'stat_stopped_desc' => 'Safety emergency stop',

    // Broadcast Table
    'broadcast_list' => 'Broadcast List',
    'broadcast_name_col' => 'Broadcast Name & Brand',
    'target_segment_col' => 'Target Segment',
    'delivery_settings_col' => 'Delivery Settings',
    'progress_col' => 'Progress',
    'failure_rate_col' => 'Failure Rate',
    'status_broadcast_draft' => 'Draft',
    'status_broadcast_scheduled' => 'Scheduled',
    'status_broadcast_running' => 'Running',
    'status_broadcast_paused' => 'Paused',
    'status_broadcast_stopped' => 'Delivery Stopped',
    'status_broadcast_completed' => 'Completed',
    'detail_and_audit' => 'Detail & Audit',
    'pause' => 'Pause',
    'resume' => 'Resume',
    'empty_broadcast' => 'No WhatsApp broadcasts yet.',
    'empty_broadcast_desc' => 'Create a broadcast to manage message delivery to eligible contacts.',
    'messages_per_day' => ':count messages/day',
    'delay_seconds' => 'Delay: :min to :max sec',
    'all_brand_prospects' => 'All Brand Prospects',

    // Header & Stats Ads Integration
    'ads_integration_title' => 'Ads Integration',
    'ads_integration_desc' => 'Monitor ad platform connections, campaign costs, and marketing performance data.',
    'tracking_diagnostics' => 'Tracking Diagnostics',
    'sync_costs' => 'Sync Costs',
    'stat_total_ad_cost' => 'Total Ad Cost',
    'stat_total_clicks' => 'Total Clicks',
    'stat_total_impressions' => 'Total Impressions',

    // Platform Connection Status
    'status_connected' => 'Connected',
    'status_unconfigured' => 'Not Configured',
    'status_attention' => 'Needs Attention',
    'status_failed' => 'Connection Failed',

    // Ad Cost History
    'ad_cost_history' => 'Daily Ad Cost History',
    'date_col' => 'Date',
    'platform_col' => 'Platform',
    'ad_campaign_col' => 'Ad Campaign',
    'cost_col' => 'Cost',
    'impressions_col' => 'Impressions',
    'clicks_col' => 'Clicks',
    'cpl_col' => 'CPL',
    'internal_campaign_col' => 'Internal Campaign',
    'empty_ad_costs' => 'No ad cost data yet.',

    // Ads Tracking Diagnostics
    'diagnostics_title' => 'Ads Tracking Diagnostics',
    'diagnostics_desc' => 'Verify ad platform connections, tracking parameter completeness, and conversion delivery status.',
    'back_to_ads' => 'Back',
    'google_connection_status' => 'Google Ads Connection Status',
    'unconfigured_msg' => 'Google Ads connection not available.',
    'unconfigured_desc' => 'Verify Google Ads integration configuration before running diagnostics.',
    'failed_msg' => 'Connection check failed.',
    'failed_desc' => 'An issue occurred while verifying integration. Please check system logs or configuration.',
    'connected_msg' => 'Connected to Google Ads API successfully!',
    'connected_desc' => 'Integration credentials validated with Google Ads account.',
    'detected_accounts' => 'Detected Ad Accounts',

    // Conversion Test
    'test_conversion_title' => 'Conversion Tracking Test',
    'test_conversion_desc' => 'Verify data readiness and conversion format before running in live advertising.',
    'test_demo_notice' => 'This form data is only used for format simulation and will not be sent to production ad accounts.',
    'run_test' => 'Run Test',
    'prospect_name' => 'Prospect Name',
    'email' => 'Email',
    'phone' => 'Phone Number',
    'click_id' => 'Google Click ID (GCLID)',
    'event_name' => 'Conversion Event Name',
    'conversion_value' => 'Conversion Value (IDR)',

    // Conversion History
    'conversion_history' => 'Conversion Delivery History',
    'time_col' => 'Time',
    'prospect_col' => 'Prospect',
    'event_col' => 'Event',
    'tracking_id_col' => 'Tracking ID',
    'value_col' => 'Value',
    'notes_col' => 'Notes',
    'empty_conversions' => 'No conversion delivery history yet.',
];
