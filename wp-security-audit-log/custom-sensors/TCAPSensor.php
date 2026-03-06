<?php
/**
 * Custom Sensors for WSA:.
 */

class WSAL_Sensors_TCAPSensor extends WSAL_AbstractSensor {
public function HookEvents()
    {
        /**
         * Use add_action() for every hook and pass the following:
         * @param string sample_hook_name
         * @param string SampleFunction - the name of the function above
         * @param int 10 - priority (Optional)
         * @param int 2 - number of parameters passed to the function (Optional)(Check the hook documentation)
         * @see http://adambrown.info/p/wp_hooks for more information on WordPress hooks
         */
        add_action('sample_hook_name', array($this, 'SampleFunction'), 10, 2);

        // User timeout
        add_action('after_custom_ajax_logout_func', array($this, 'user_timeout'), 10, 1);

        // Activity completion
        add_action('activity_completion', array($this, 'activity_completion_event'), 10, 2);

        // User submitted data
        add_action('profile_update', array($this, 'user_submitted_data'), 10, 2);

        add_action('login_failure', array($this, 'login_failure_hook'), 10, 1);
        add_action('login_success', array($this, 'login_success_hook'), 10, 1);        
        add_action('event_page_view', array($this, 'event_page_view_hook_new'), 10, 2);
        add_action('event_action', array($this, 'event_action_hook'), 10, 2);
        add_action('event_submit', array($this, 'event_submit_hook'), 10, 2);
        add_action('event_scenario_completed', array($this, 'event_scenario_completed_hook'), 10, 3);
        add_action('event_scenario_started', array($this, 'event_scenario_started_hook'), 10, 3);
    }

    public function user_timeout($user_id)
    {
        if ($user_id) {

            $alertCode = 10000;

            $alertText = "Successfully logged or timed out out.";

            $variables = array(
                'CustomAlertText' => $alertText,
            );

            $this->plugin->alerts->Trigger(
                $alertCode,
                $variables,
                true
            );
        }
    }

    public function activity_completion_event($user_id, $quiz_string)
    {

        $alertCode = 9993;
        $variables = array(
            "CustomAlertText" => $quiz_string,
        );
        $this->plugin->alerts->Trigger(
            $alertCode,
            $variables,
            true
        );
    }

    public function user_submitted_data($user_id, $old_user_data)
    {

        $urge_surfing_times_per_week = get_the_author_meta('meta_us_times_per_week', $user_id);
        $alertCode = 9992;
        $variables = array(
            "CustomAlertText" => "Submitted data",
        );

        $this->plugin->alerts->Trigger(
            $alertCode,
            $variables,
            true
        );
    }

    // Fields:
    // - User ID
    public function login_failure_hook($user_id)
    {
        // Get username
        $user = get_user_by('id', $user_id);

        $alertCode = 10001;
        $variables = array(
            "Message" => "Log in failed",
            "EventType" => "Login",
            "User" => $user,
        );

        $this->plugin->alerts->Trigger(
            $alertCode,
            $variables,
            true
        );
    }

    // Fields:
    // - User ID
    public function login_success_hook($user_id)
    {

        // Get username
        $user = get_user_by('id', $user_id);

        $alertCode = 10003;
        $variables = array(
            "Message" => "Logged in to the app",
            "EventType" => "login",
            "Object" => "user",
            "User" => $user,
        );

        $this->plugin->alerts->Trigger(
            $alertCode,
            $variables,
            true
        );
    }

    // Fields:
    // - User ID
    public function event_page_view_hook($user_id, $post_id)
    {

        // Get username
        $user = get_user_by('id', $user_id);
        $username = $user->user_login;

        $post = get_post($post_id);
        $post_title = get_the_title($post_id);
        $post_url = get_the_permalink($post_id);

        // 1. Check if the post type is 'scenario'
        $post_type = get_post_type($post_id);
        $parent_title = "";

        if ($post_type == "scenario") {
        // 2. Check if it has children
        $parent_id = get_topmost_parent_id($post);

            // Yes: It is the parent, just say it's title
            if ($parent_id == $post_id) {

            // No: It is a child
            } else {

                // a. Get the parent scenario title 
                //    and concat it before the scenario child title, 
                //    eg. "Hanging out with friends who inject: Slide 1"
                $parent_title = get_the_title($parent_id);
            }
        }

        $message = "";

        if ($parent_title != "") {
            $message = "Viewed the page '{$post_title}' from the scenario '{$parent_title}' ({$post_url})";
        } else {
            $message = "Viewed the page '{$post_title}' ({$post_url})";
        }

        $alertCode = 10004;
        $variables = array(
            "Message" => $message,
            "EventType" => "viewed",
            "User" => $user,
        );

        $this->plugin->alerts->Trigger(
            $alertCode,
            $variables,
            true
        );
    }

    public function event_page_view_hook_new($user_id, $message)
    {

        // Get username
        $user = get_user_by('id', $user_id);
        $username = $user->user_login;

        $alertCode = 10004;
        $variables = array(
            "Message" => $message,
            "EventType" => "viewed",
            "User" => $user,
        );

        $this->plugin->alerts->Trigger(
            $alertCode,
            $variables,
            true
        );
    }

    public function event_action_hook($user_id, $message)
    {

        // Get username
        $user = get_user_by('id', $user_id);
        $username = $user->user_login;

        $alertCode = 10004;
        $variables = array(
            "Message" => $message,
            "EventType" => "activated",
            "User" => $user,
        );

        $this->plugin->alerts->Trigger(
            $alertCode,
            $variables,
            true
        );
    }

    public function event_submit_hook($user_id, $message)
    {

        // Get username
        $user = get_user_by('id', $user_id);
        $username = $user->user_login;

        $alertCode = 10008;
        $variables = array(
            "Message" => $message,
            "EventType" => "submitted",
            "User" => $user,
        );

        $this->plugin->alerts->Trigger(
            $alertCode,
            $variables,
            true
        );
    }

    public function event_scenario_started_hook($user_id, $post_id, $scenario_id)
    {
       // Get username
        $user = get_user_by('id', $user_id);
        $username = $user->user_login;

        $post = get_post($post_id);
        $post_title = get_the_title($post_id);
        $post_url = get_the_permalink($post_id);

        // Get the parent title
        $scenario_title = get_the_title($scenario_id);

        $message = "User has started a scenario: {$scenario_title}";

        $alertCode = 10006;
        $variables = array(
            "PreText" => "User has started a scenario:",
            "Scenario" => $scenario_title,
            "Message" => $message,
            "EventType" => "viewed",
            "User" => $user,
        );

        $this->plugin->alerts->Trigger(
            $alertCode,
            $variables,
            true
        );

    }

    public function event_scenario_completed_hook($user_id, $post_id, $scenario_id)
    {

        // Get username
        $user = get_user_by('id', $user_id);
        $username = $user->user_login;

        $post = get_post($post_id);
        $post_title = get_the_title($post_id);
        $post_url = get_the_permalink($post_id);

        // Get the parent title
        $scenario_title = get_the_title($scenario_id);

        // Get the parent meta key, eg. 'meta_people_s1'
        $scenario_key = get_meta_by_id("scenario_assignment", $scenario_id);

        // Get all data associated with parent key
        $scenario_suffixes = get_answer_key_suffixes();

        $answers = array();

        // Loop through suffix strings
        // Create an array by pulling quiz answers from the user
        foreach ($scenario_suffixes as $key => $suffix) {
            // eg. meta_people_s1 . _q1
            $meta_key = $scenario_key . $suffix;
            $response = get_user_data_by_id($meta_key, $user_id);
            array_push($answers, $response);
        }

        // Start the message
        $message = "";

        // Add answers to message
        foreach ($answers as $key => $answer) {
            $i = $key + 1;
            $message .= "[ Answer #" . $i . ". " . $answer . " ]";
        }

        $final_message = "User has completed a scenario: {$scenario_title}, with the following answers: {$message}:     ";

        $alertCode = 10005;
        $variables = array(
            "PreText" => "User has completed a scenario:",
            "Scenario" => $scenario_title,
            "Message" => $final_message,
            "EventType" => "viewed",
            "User" => $user,
        );

        $this->plugin->alerts->Trigger(
            $alertCode,
            $variables,
            true
        );
    }

    /**
     * Sample function with 0 or more parameters.
     * Create one function for each hook:
     * @param anyType $paramname (Optional)
     */
    public function SampleFunction($value_1 = null, $value_2 = null)
    {
        /**
         * @var int (4 digit) $alertCode Alert code (3 types of criticality level)
         * @example Critical 2222, Warning 3333, Notice 4444
         */
        $alertCode = 2222;

        /**
         * @var string: the alert text
         */
        $alertText = 'Sample alert text';

        /**
         * @var array $variables used in the alert (With 1 or more elements)
         * { @var string $alertText }
         */
        $variables = array(
            'Message' => $alertText,
        );

        $this->plugin->alerts->Trigger($alertCode, $variables);
    }
}
