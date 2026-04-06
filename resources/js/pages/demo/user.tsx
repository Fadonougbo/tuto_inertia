

const User=({user})=>{

    return <ul>
            <li>{user.id}</li>
            <li>{user.name}</li>
            <li>{user.email}</li>
    </ul>
}

export default User;