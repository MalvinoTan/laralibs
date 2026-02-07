<?php

namespace PsiMikroskil\Laralibs\Database;

use LDAP\Connection;
use LDAP\Result;
use PsiMikroskil\Laralibs\Database\Exceptions\LdapConnectionException;
use Throwable;

/**
 * A helper class designed to simplify interactions with an LDAP server.
 */
class Ldap
{
    /**
     * Current ldap connection instance
     *
     * @var Connection $connection
     */
    protected Connection $connection;

    /**
     * Ldap raw result from a ldap search
     *
     * @var Result $result
     */
    protected Result $result;

    /**
     * The default Base Distinguished Name (DN) for operations.
     * Think of this as the default starting "folder" or location for searches in the LDAP tree.
     *
     * @var string $default_dn
     */
    protected string $default_dn;

    /**
     * A cache for the parsed data from a search result.
     * Storing the data here prevents reparsing the same result multiple times.
     *
     * @var array|null
     */
    protected ?array $parsed_data;

    /**
     * Constructor
     * Build ldap connection
     *
     * @param string $hostname
     * @param int $port
     * @param string $default_dn
     * @param int $protocol_version
     */
    public function __construct(string $hostname, int $port, string $default_dn, int $protocol_version = 3)
    {
        $connection = ldap_connect($hostname, $port);

        if ($connection === false) {
            throw new LdapConnectionException("Could not connect to LDAP server at $hostname:$port");
        }

        $this->connection = $connection;
        $this->default_dn = $default_dn;
        ldap_set_option($this->connection, LDAP_OPT_PROTOCOL_VERSION, $protocol_version);
    }

    /**
     * Close current connection when object is destroyed
     */
    public function __destruct()
    {
        $this->close();
    }

    /**
     * Close active ldap connection
     *
     * @return void
     */
    public function close(): void
    {
        if (isset($this->connection)) {
            ldap_close($this->connection);
            unset($this->connection);
        }
    }

    /**
     * A simple method to check if a user exists in the LDAP directory.
     *
     * @param string $username
     * @return bool
     */
    public function userExist(string $username): bool
    {
        $safe_username = ldap_escape($username, '', LDAP_ESCAPE_FILTER);
        $search = $this->search("uid=" . $safe_username)->parse();

        return $search['count'] != 0;
    }

    /**
     * Converts the raw LDAP search result into a structured PHP array.
     * This makes the data much easier to work with.
     *
     * @param int|null $id
     * @return mixed
     */
    public function parse(int $id = null): mixed
    {
        $entries = $this->parsed_data ?? ($this->parsed_data = ldap_get_entries($this->getConnection(), $this->getResult()));

        if (is_null($id)) {
            return $entries;
        }

        return $entries[$id] ?? null;
    }

    /**
     * Gets the current LDAP connection resource.
     *
     * @return Connection|null
     */
    public function getConnection(): Connection|null
    {
        return $this->connection ?? null;
    }

    /**
     * Gets the raw LDAP search result identifier.
     *
     * @return Result|null
     */
    public function getResult(): Result|null
    {
        return $this->result ?? null;
    }

    /**
     * Performs a search on the LDAP directory using a specific filter.
     * The result is stored internally and should be accessed using the `parse()` method.
     *
     * @param string $filter
     * @return $this
     */
    public function search(string $filter): self
    {
        try {
            $this->parsed_data = null;
            $this->result = ldap_search($this->getConnection(), $this->default_dn, $filter);
            return $this;
        } catch (Throwable $exception) {
            throw new LdapConnectionException("LDAP Connection Failed", 500, $exception);
        }
    }

    /**
     * Attempts to authenticate a user with a username and password.
     * This method first searches for the user's full DN based on their username,
     * then uses that DN to attempt a bind (login) with the provided password.
     *
     * @param string $username
     * @param string $password
     * @return bool
     */
    public function bind(string $username, string $password): bool
    {
        try {
            $safe_username = ldap_escape($username, '', LDAP_ESCAPE_FILTER);
            $user = $this->search("uid=" . $safe_username)->parse();

            if ($user['count'] === 0) {
                return false;
            }

            return ldap_bind($this->getConnection(), $user[0]['dn'], $password);
        } catch (Throwable) {
            return false;
        }
    }
}