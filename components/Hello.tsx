import { StyleSheet, Text, View } from 'react-native'
import React from 'react'

const Hello = () => {
  return (
    <View style={styles.container}>
      <Text style={styles.text}>Hello Component</Text>
    </View>
  )
}

export default Hello

const styles = StyleSheet.create({
  container: {
    padding: 20,
  },
  text: {
    fontSize: 20,
    color: '#000',
  }
})
