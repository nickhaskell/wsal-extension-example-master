<?php
/**
 * Our list of events.
 *
 * @package wsal
 */

// phpcs:disable WordPress.WP.I18n.UnorderedPlaceholdersText 
// phpcs:disable WordPress.WP.I18n.MissingTranslatorsComment

$custom_alerts = array(
	esc_html__( 'KICKNIC Alerts', 'wp-security-audit-log-kicknic' ) => array(
		esc_html__( 'KICKNIC Alerts Content', 'wp-security-audit-log-kicknic' ) => array(
            array( // WORKS
                10000, 
                E_NOTICE, 
                __( 'User logged out', 'wp-security-audit-log-kicknic' ), 
                __( '%Message%', 'wp-security-audit-log-kicknic' ),
                array(),
                array(),
                'user',
                'logout',
            ),
            array( // NOT RELEVANT
                10001, 
                E_NOTICE, 
                __( 'User login failure', 'wp-security-audit-log-kicknic' ), 
                __( '%Message%', 'wp-security-audit-log-kicknic' ),
                array(),
                array(),
                'user',
                'failed-login',
            ),
            array( // NOT RELEVANT
                10002, 
                E_NOTICE, 
                __( 'User manually rejected video call', 'wp-security-audit-log-kicknic' ), 
                __( '%Message%', 'wp-security-audit-log-kicknic' ),
				array(),
				array(),
				'user', 
				'stopped',
            ),
            array( // WORKS
                10003, 
                E_NOTICE, 
                __( 'User logged in', 'wp-security-audit-log-kicknic' ), 
                __( '%Message%', 'wp-security-audit-log-kicknic' ),
                array(),
				array(),
				'user', 
				'login',
            ),
            array( // WORKS
                10004, 
                E_NOTICE, 
                __( 'Page view', 'wp-security-audit-log-kicknic' ), 
                __( '%Message%', 'wp-security-audit-log-kicknic' ),
                array(),
				array(),
				'post', 
				'viewed',
            ),
            array( // WORKS
                10005, 
                E_NOTICE, 
                __( 'Scenario completed', 'wp-security-audit-log-kicknic' ), 
                __( '%Message%', 'wp-security-audit-log-kicknic' ),
                array(),
				array(),
				'post', 
				'viewed',
            ),
            array( // WORKS
                10006, 
                E_NOTICE, 
                __( 'Scenario started', 'wp-security-audit-log-kicknic' ), 
                __( '%Message%', 'wp-security-audit-log-kicknic' ),
                array(),
				array(),
				'post', 
				'viewed',
            ),
            array(
                10007, 
                E_NOTICE, 
                __( 'User performed action', 'wp-security-audit-log-kicknic' ), 
                __( '%Message%', 'wp-security-audit-log-kicknic' ),
                array(),
				array(),
				'user', 
				'action',
            ),
            array(
                10008, 
                E_NOTICE, 
                __( 'User submitted data', 'wp-security-audit-log-kicknic' ), 
                __( '%Message%', 'wp-security-audit-log-kicknic' ),
                array(),
				array(),
				'user', 
				'action',
            ),
		),
	),
);
