import { user } from "@/routes/demo";
import { User } from "@/types";
import { Head, Link } from "@inertiajs/react"

const Users=({users}:{users:User[]})=>{


    return (
       <>

        <head>
            <title>Users</title>
        </head>

         <ul>
            {
                users.map((element)=>
                
                    <li key={element.id}>
                        
                        <Link href={user({user:element.id})} className="active">
                        {element.name}
                        </Link>

                    </li>
                
                )
            }
        </ul>
       </>
    )
}

export default Users;