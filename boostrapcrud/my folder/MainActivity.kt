package com.example.contactmanager

import android.app.AlertDialog
import android.content.Intent
import android.os.Bundle
import android.text.Editable
import android.text.TextWatcher
import android.widget.*
import androidx.appcompat.app.AppCompatActivity
import com.example.contactmanager.R
import com.example.contactmanager.adapters.ContactAdapter
import com.example.contactmanager.database.DBHelper
import com.example.contactmanager.models.Contact

class MainActivity : AppCompatActivity(), ContactAdapter.ContactListener {

    lateinit var db: DBHelper
    lateinit var lvContacts: ListView
    lateinit var etSearch: EditText
    lateinit var btnAddContact: ImageButton
    var contactList = ArrayList<Contact>()
    var userId = 0
    lateinit var adapter: ContactAdapter

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_main)

        db = DBHelper(this)
        lvContacts = findViewById(R.id.lvContacts)
        etSearch = findViewById(R.id.etSearch)
        btnAddContact = findViewById(R.id.btnAddContact)

        userId = intent.getIntExtra("userId", 0)

        loadContacts()

        // Search functionality
        etSearch.addTextChangedListener(object : TextWatcher {
            override fun beforeTextChanged(s: CharSequence?, start: Int, count: Int, after: Int) {}
            override fun onTextChanged(s: CharSequence?, start: Int, before: Int, count: Int) {}
            override fun afterTextChanged(s: Editable?) {
                filterContacts(s.toString())
            }
        })

        // Add Contact
        btnAddContact.setOnClickListener {
            val i = Intent(this, AddContactActivity::class.java)
            i.putExtra("userId", userId)
            startActivity(i)
        }
    }

    private fun loadContacts() {
        contactList = db.getContacts(userId)
        adapter = ContactAdapter(this, contactList, this)
        lvContacts.adapter = adapter
    }

    private fun filterContacts(query: String) {
        val filtered = contactList.filter {
            it.name.contains(query, ignoreCase = true) || it.phone.contains(query)
        }
        adapter = ContactAdapter(this, ArrayList(filtered), this)
        lvContacts.adapter = adapter
    }

    // ===== ContactAdapter Listener =====
    override fun onEdit(contact: Contact) {
        val i = Intent(this, AddContactActivity::class.java)
        i.putExtra("contactId", contact.id)
        i.putExtra("userId", userId)
        startActivity(i)
    }

    override fun onDelete(contact: Contact) {
        AlertDialog.Builder(this)
            .setTitle("Delete Contact")
            .setMessage("Are you sure you want to delete ${contact.name}?")
            .setPositiveButton("Yes") { _, _ ->
                db.deleteContact(contact.id)
                loadContacts()
                Toast.makeText(this, "Deleted", Toast.LENGTH_SHORT).show()
            }
            .setNegativeButton("Cancel", null)
            .show()
    }

    override fun onResume() {
        super.onResume()
        loadContacts() // Refresh list after add/edit
    }
}